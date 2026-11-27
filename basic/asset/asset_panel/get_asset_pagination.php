<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
?>
<?php

if (session_id() == ""){
      session_start(); 
    }
$sessionid = $_SESSION['ERP_SESS_ID'];

$tabValue = $_POST['tabValue'];
$tab_ID = $_POST['tab_ID'];
// echo "$tabValue";exit;
$limit = $_POST['limit'];

$page = 1;
if($_POST['page']){
if($_POST['page'] > 1)
{
  $start = (($_POST['page'] - 1) * $limit);
  $page = $_POST['page'];
}else{
  $start = 0;
}
} 
else if(isset($_SESSION['pgNum'])){

  if($_POST['start']==0){
    $start = 0;
  }else{
  $start = (($_SESSION['pgNum'] - 1) * $limit);
  $page = $_SESSION['pgNum'];
}
  
}
else{
  $start = 0;
}

$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];

$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;

$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
// echo $filter_query;
// exit();

$statement = mysqli_query($con, $query);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
//$statement->execute();

$total_filter_data = mysqli_num_rows($statement);

$output ="";
$output1 ="";






//From here changes start as per requirment

//item

  if ($pageName == "item_details") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->name . '</td>
                             <td>' . $fetch->UOM . '</td>
                             <td>' . $fetch->hsn . '</td>
                             <td>' . $fetch->subtypenm . '</td>
                             <td>' . $fetch->consumable . '</td>
                             <td>' . $fetch->asset_type . '</td>
                             <td>' . $fetch->asset_code . '</td>
                             <td>';
                                    $stage_no  = $fetch->aprvl_stage;
                                    $stat      = $fetch->status;
                                    $url       = 'asset/asset_panel/asset_listing.php';
                                    $menuid    = getMenuById($con,$url);// provide menu id
                                    $table     = "aset_item_msg_dtls";//details table name
                                    $fieldname = "aset_id";// parent id coulmn name in details table
                                    $refid     = $fetch->id;//parent id of main table
                                    $refcolmn  = "app_status";
                                    $getfield  ="stage_remark";//to fetch approved by id from details table
                                    if ($stat == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color:Orange';
                                   } else {
                                       $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                       $color = 'color:green';
                                    }

                $output .= '<b style="' . $color . '">' . $status . '</b>
                          </td>
                          <td>' . $fetch->created_on . '</td>
                          <td>';
                                    $empid = $fetch->created_by; 
                                     $url = "asset/asset_panel/asset_listing.php";
                                     $menuid = getMenuById($con, $url);
                                     $deptid = getdeptid($con, $empid);
                                     $stage_no = $fetch->aprvl_stage;
                                     $stat = $fetch->status; 
                                     //echo "<pre>";print_r($fetch);

                                     if ($stat == 0 || $stat == 2) {
                                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                         $color = 'color:Red';
                                    } else {
                                         $data = statuswithother($con, 'aset_item_msg_dtls', 'aset_id', $fetch->id, $stat, 'approved_by');
                                         $color = 'color:Green';
                                    }

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>
                          </td>
                          <td class="text-center viewp">';
                           $app_status = $fetch->status;
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                            if (($app_status == '0' ) && $fetch->created_by == $sessionid) { 
                            
               $output .= '<a href="asset_item_edit.php?id='. $fetch->id .'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                             } 

                $output .= '<a href="add_item_creation_view.php?id=' . $fetch->id . '">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                         </td>
                      </tr>';
            
            }
      }
}


  if ($pageName == "item_pending" && $tab_ID == 0) { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
            $url = 'asset/asset_panel/asset_listing.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->aprvl_stage;
            $stat = $fetch->status;
            $createddate = $fetch->created_on;
            $created_by=$fetch->created_by;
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
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->name . '</td>
                             <td>' . $fetch->UOM . '</td>
                             <td>' . $fetch->hsn . '</td>
                             <td>' . $fetch->subtypenm . '</td>
                             <td>' . $fetch->consumable . '</td>
                             <td>' . $fetch->asset_type . '</td>
                             <td>' . $fetch->asset_code . '</td>
                             <td>';
                                    $stage_no  = $fetch->aprvl_stage;
                                    $stat      = $fetch->status;
                                    $url       = 'asset/asset_panel/asset_listing.php';
                                    $menuid    = getMenuById($con,$url);// provide menu id
                                    $table     = "aset_item_msg_dtls";//details table name
                                    $fieldname = "aset_id";// parent id coulmn name in details table
                                    $refid     = $fetch->id;//parent id of main table
                                    $refcolmn  = "app_status";
                                    $getfield  ="stage_remark";//to fetch approved by id from details table
                                    if ($stat == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color:Orange';
                                   } else {
                                       $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                       $color = 'color:green';
                                    }

                $output .= '<b style="' . $color . '">' . $status . '</b>
                          </td>
                          <td>' . $fetch->created_on . '</td>
                          <td>';
                                    $empid = $fetch->created_by; 
                                   $url = "asset/asset_panel/asset_listing.php";
                                   $menuid = getMenuById($con, $url);
                                   $deptid = getdeptid($con, $empid);
                                   $stage_no = $fetch->aprvl_stage;
                                   $stat = $fetch->status; 
                                   if ($stat == 0 || $stat == 2) {
                                       $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                       $color = 'color:Red';
                                  } else {
                                       $data = statuswithother($con, 'aset_item_msg_dtls', 'aset_id', $fetch->id, $stat, 'approved_by');
                                       $color = 'color:Green';
                                  } 

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>
                          </td>
                          <td class="text-center viewp">';
                           $app_status = $fetch->status;
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                            if (($app_status == '0' ) && $fetch->created_by == $sessionid) { 
                            
               $output .= '<a href="asset_item_edit.php?id='. $fetch->id .'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                             } 
                             if (( $app_status == '3') && $fetch->created_by == $sessionid) {
                             
                $output .= '<a href="asset_item_edit.php?id='. $fetch->id .'"> <button type="button" ><i class="fa-sharp fa-solid fa-clipboard-check"></i> Edit</button></a>';

                           } 

                $output .= '<a href="asset_item_creation_view.php?id=' . $fetch->id . '">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                         </td>
                             
                            
                      </tr>';
            
            }
      }
}
}


if( ($pageName == "item_pending" && $tab_ID == 3 ) || ($pageName == "item_pending" && $tab_ID == 4)) { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
            
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->name . '</td>
                             <td>' . $fetch->UOM . '</td>
                             <td>' . $fetch->hsn . '</td>
                             <td>' . $fetch->subtypenm . '</td>
                             <td>' . $fetch->consumable . '</td>
                             <td>' . $fetch->asset_type . '</td>
                             <td>' . $fetch->asset_code . '</td>
                             <td>';
                                    $stage_no  = $fetch->aprvl_stage;
                                    $stat      = $fetch->status;
                                    $url       = 'asset/asset_panel/asset_listing.php';
                                    $menuid    = getMenuById($con,$url);// provide menu id
                                    $table     = "aset_item_msg_dtls";//details table name
                                    $fieldname = "aset_id";// parent id coulmn name in details table
                                    $refid     = $fetch->id;//parent id of main table
                                    $refcolmn  = "app_status";
                                    $getfield  ="stage_remark";//to fetch approved by id from details table
                                    if ($stat == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color:Orange';
                                   } else {
                                       $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                       $color = 'color:green';
                                    }

                $output .= '<b style="' . $color . '">' . $status . '</b>
                          </td>
                          <td>' . $fetch->created_on . '</td>
                          <td>';
                                    $empid = $fetch->created_by; 
                                   $url = "asset/asset_panel/asset_listing.php";
                                   $menuid = getMenuById($con, $url);
                                   $deptid = getdeptid($con, $empid);
                                   $stage_no = $fetch->aprvl_stage;
                                   $stat = $fetch->status; 
                                   if ($stat == 0 || $stat == 2) {
                                       $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                       $color = 'color:Red';
                                  } else {
                                       $data = statuswithother($con, 'aset_item_msg_dtls', 'aset_id', $fetch->id, $stat, 'approved_by');
                                       $color = 'color:Green';
                                  } 

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>
                          </td>
                          <td class="text-center viewp">';
                           $app_status = $fetch->status;
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                            if (($app_status == '0' ) && $fetch->created_by == $sessionid) { 
                            
               $output .= '<a href="asset_item_edit.php?id='. $fetch->id .'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                             } 
                             if (( $app_status == '3') && $fetch->created_by == $sessionid) {
                             
                $output .= '<a href="asset_item_edit.php?id='. $fetch->id .'"> <button type="button" ><i class="fa-sharp fa-solid fa-clipboard-check"></i> Edit</button></a>';

                           } 

                $output .= '<a href="asset_item_creation_view.php?id=' . $fetch->id . '">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                         </td>
                             
                            
                      </tr>';
            
            }
      }
}



//for procurement listing page
if ($pageName == "proc_details") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->aset_pr_no . '</td>
                             <td>' . $fetch->created_on . '</td>
                              <td>';
                                $id = $fetch->xid;
                                $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
                                $fetch_name = mysqli_fetch_object($query1);
                                $name = $fetch_name->fullname;
                                $output .=  $name . '</td>
                                <td>';
                                $id = $fetch->xid;
                                $query = mysqli_query($con, "SELECT x.*,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.last_id = '$id' AND x.req_for = y.id");

                                $fetch_name = mysqli_fetch_object($query);
                                $name = $fetch_name->fullname;
                                $output .=  $name . '</td>
                                <td>';
                                $id = $fetch->xid;
                                $qry = "SELECT x.*, y.name, z.pr_id, z.amount FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id LEFT JOIN aset_pr_req_to as z on x.last_id=z.pr_id WHERE z.pr_id = '$id' GROUP BY x.id DESC";
                                $query2 = mysqli_query($con, $qry);
                                $j = 1;
                                while ($ftch_dtl = mysqli_fetch_object($query2)) {
                                    $output .= '<b>' . $j++ . '.</b>' . $abc = $ftch_dtl->name . '<br>';
                                }
                                $output .= '</td>
                             <td>' . $fetch->pname . '</td>
                             <td>' . $fetch->godown . '</td>
                             <td>';
                                  $stage_no  = $fetch->stage_no;
                                  $stat      = $fetch->xstatus;
                                  $url       = 'asset/asset_panel/procurement_list.php';
                                  $menuid    = getMenuById($con,$url);// provide menu id
                                  $table     = "aset_pr_req_to";//details table name
                                  $fieldname = "pr_id";// parent id coulmn name in details table
                                  $refid     = $fetch->xid;//parent id of main table
                                  $refcolmn  = "status";
                                  $getfield  ="stage_remark";//to fetch approved by id from details table
                                  if ($stat == '0') {
                                  $status = 'Raised';
                                  $output .= '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">' . $status . '</span>';
                                  
                                 } else {
                                     $status = getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                  

                                  if ($stat == '1') {
                                  $output .= '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';
                                 }
                                 if ($stat == '3') {
                                  $output .= '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">' . $status . '</span>';
                                 }
                                 if ($stat == '4') {
                                  $output .= '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">' . $status . '</span>';
                                 }
                                 if ($stat == '6') {
                                  $output .= '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">' . $status . '</span>';
                                 }
                                 if ($stat == '2') {
                                  $output .= '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">' . $status . '</span>';
                                 }
                             }

                       $output .= '</td>
                                <td>';
                                     $empid = $fetch->created_by; 
                                     // $project_id = $fetch->project;
                                     // $subproj_id = '498';
                                     $url = "asset/asset_panel/procurement_list.php";
                                     $menuid = getMenuById($con, $url);
                                     $deptid = getdeptid($con, $empid);
                                     $stage_no = $fetch->xstage;
                                     $stat = $fetch->xstatus; 
                                     if ($stat == 0 ) {
                                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                         $color = 'color:#cf8e09';
                                    }
                                     else if ( $stat == 2) {
                                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                         $color = 'color:#696cff';
                                    } else {
                                         $data = statuswithother($con, 'aset_pr_req_to', 'pr_id', $fetch->xid, $stat, 'req_to');
                                         if($stat == 1){
                                         $color = 'color:#419f0f';
                                     }
                                     if($stat == 3){
                                         $color = 'color:#a74402';
                                     }
                                     if($stat == 4){
                                         $color = 'color:#696cff';
                                     }
                                     if($stat == 6){
                                         $color = 'color:#ed063ed6';
                                     }
                                    } 

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>
                          </td>
                          <td>';
                            $id = $fetch->xid;
                            $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");

                            $fetch_position = mysqli_fetch_object( $query);
                            $date = $fetch_position->date;
                                $output .=  $date . '</td>
                          <td class="text-center viewp">';
                           //$app_status = $fetch->status;
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                            if($fetch->xstatus == 0 && $fetch->created_by == $sessionid) { 
                            
               $output .= '<a href="procurement_edit.php?id='. $fetch->xid .'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                             } 

                $output .= '<a href="procurement_dtls_view.php?id=' . $fetch->xid . '">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                         </td>
                      </tr>';
            }
      }
}


if ($pageName == "proc_pending") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
            // $url = 'asset/asset_panel/procurement_list.php';
            // $menuid = getMenuById($con,$url);
            // $stage_no=$fetch->stage_no;
            // $stat = $fetch->xstatus;
            // $createddate = $fetch->created_on;
            // $created_by=$fetch->created_by;
            // $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
            // $getapproval=mysqli_fetch_object($approval_sqry);
            // $parent_id = $getapproval->id;
            // $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

            // $stage_number = mysqli_num_rows($approval_sqrydtls1);
            // if($stage_number==0){
            //     $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
            //     $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
            //     $dtls_emp_type = $getapproval_final->emp_type;
            // }else{
            //     $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
            //     $getapproval_emp=mysqli_fetch_object($approval_emp);
            //     $dtls_emp_type = $getapproval_emp->emp_type;

            // }
            // $dept_id=getdeptid($con,$created_by);
            // $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
            // $appr_arr=explode(",",$approvar);
            // $emp_id = $_SESSION['ERP_SESS_ID'];
            // if(in_array($emp_id,$appr_arr)){
                                                       
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->aset_pr_no . '</td>
                             <td>' . $fetch->created_on . '</td>
                              <td>';
                                $id = $fetch->xid;
                                $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
                                $fetch_name = mysqli_fetch_object($query1);
                                $name = $fetch_name->fullname;
                                $output .=  $name . '</td>
                                <td>';
                                $id = $fetch->xid;
                                $query = mysqli_query($con, "SELECT x.*,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.last_id = '$id' AND x.req_for = y.id");

                                $fetch_name = mysqli_fetch_object($query);
                                $name = $fetch_name->fullname;
                                $output .=  $name . '</td>
                                <td>';
                                $id = $fetch->xid;
                                $qry = "SELECT x.*, y.name, z.pr_id, z.amount FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id LEFT JOIN aset_pr_req_to as z on x.last_id=z.pr_id WHERE z.pr_id = '$id' GROUP BY x.id DESC";
                                $query2 = mysqli_query($con, $qry);
                                $j = 1;
                                while ($ftch_dtl = mysqli_fetch_object($query2)) {
                                    $output .= '<b>' . $j++ . '.</b>' . $abc = $ftch_dtl->name . '<br>';
                                }
                                $output .= '</td>
                             <td>' . $fetch->pname . '</td>
                             <td>' . $fetch->godown . '</td>
                             <td>';
                                   $stage_no  = $fetch->stage_no;
                                  $stat      = $fetch->xstatus;
                                  $url       = 'asset/asset_panel/procurement_list.php';
                                  $menuid    = getMenuById($con,$url);// provide menu id
                                  $table     = "aset_pr_req_to";//details table name
                                  $fieldname = "pr_id";// parent id coulmn name in details table
                                  $refid     = $fetch->xid;//parent id of main table
                                  $refcolmn  = "status";
                                  $getfield  ="stage_remark";//to fetch approved by id from details table
                                  if ($stat == '0') {
                                  $status = 'Raised';
                                  $output .= '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">' . $status . '</span>';
                                  
                                 } else {
                                     $status = getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                  

                                  if ($stat == '1') {
                                  $output .= '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';
                                 }
                                 if ($stat == '3') {
                                  $output .= '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">' . $status . '</span>';
                                 }
                                 if ($stat == '4') {
                                  $output .= '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">' . $status . '</span>';
                                 }
                                 if ($stat == '6') {
                                  $output .= '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">' . $status . '</span>';
                                 }
                                 if ($stat == '2') {
                                  $output .= '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">' . $status . '</span>';
                                 }
                             }

                       $output .= '</td>
                                <td>';
                                     $empid = $fetch->created_by; 
                                     // $project_id = $fetch->project;
                                     // $subproj_id = '498';
                                     $url = "asset/asset_panel/procurement_list.php";
                                     $menuid = getMenuById($con, $url);
                                     $deptid = getdeptid($con, $empid);
                                     $stage_no = $fetch->stage_no;
                                     $stat = $fetch->xstatus; 
                                     if ($stat == 0 ) {
                                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                         $color = 'color:#cf8e09';
                                    }
                                     else if ( $stat == 2) {
                                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                         $color = 'color:#696cff';
                                    } else {
                                         $data = statuswithother($con, 'aset_pr_req_to', 'pr_id', $fetch->xid, $stat, 'req_to');
                                         if($stat == 1){
                                         $color = 'color:#419f0f';
                                     }
                                     if($stat == 3){
                                         $color = 'color:#a74402';
                                     }
                                     if($stat == 4){
                                         $color = 'color:#696cff';
                                     }
                                     if($stat == 6){
                                         $color = 'color:#ed063ed6';
                                     }
                                    } 

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>
                          </td>
                          <td>';
                            $id = $fetch->xid;
                            $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");

                            $fetch_position = mysqli_fetch_object( $query);
                            $date = $fetch_position->date;
                                $output .=  $date . '</td>
                           <td class="text-center viewp">';
                           //$app_status = $fetch->status;
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                if($fetch->xstatus == 0 && $fetch->created_by == $sessionid) { 
                            
               $output .= '<a href="procurement_edit.php?id='. $fetch->xid .'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                             } 
                if($fetch->xstatus == 3 && $fetch->created_by == $sessionid) {
                             
                $output .= '<a href="procurement_edit.php?id='. $fetch->xid .'"> <button type="button" ><i class="fa-sharp fa-solid fa-clipboard-check"></i> Edit</button></a>';

                           } 

                $output .= '<a href="procurement_view.php?id=' . $fetch->xid . '">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                         </td>
                             
                            
                      </tr>';
            }
      }
}
//}



if ($pageName == "stock_entry_dtls") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->auto_serial . '</td>
                             <td>' . $fetch->serial_no . '</td>
                             <td>' . $fetch->description . '</td>
                              <td>';
                                if( $fetch->aset_category != '') {
                                $aset_category = $fetch->aset_category;
                                $output .=  $aset_category ;
                                } 
                                $output .= '</td>
                                <td>';
                                if( $fetch->aset_subcatagory != '') {
                                $aset_subcatagory = $fetch->aset_subcatagory;
                                $output .=  $aset_subcatagory;
                                } 
                                $output .= '</td>
                                <td>' . $fetch->date_purchase . '</td>
                                <td>' . $fetch->supplier . '</td>
                                <td>' . $fetch->inv_no . '</td>
                                <td>' . $fetch->qty . '</td>
                                <td>';
                                $serial = $fetch->item_name;
                                $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;

                                if(mysqli_num_rows($ass_data) > 0) {
                                    while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                    $output .=  $fetch_ass_data->name;
                                    }
                                  }
                                $output .= '</td>
                                <td>' . $fetch->godowo . '</td>
                               <td></td>
                             <td></td>
                             <td>';
                                   $stage_no  = $fetch->stage;
                                   $stat      = $fetch->status;
                                   $url       = 'asset/asset_panel/stock_list_appr.php';
                                   $menuid    = getMenuById($con,$url);// provide menu id
                                   $table     = "asset_stock_entry_msg_dtls";//details table name
                                   $fieldname = "stock_entry_id";// parent id coulmn name in details table
                                   $refid     = $fetch->id;//parent id of main table
                                   $refcolmn  = "app_status";
                                   $getfield  ="stage_remark";//to fetch approved by id from details table
                                   if ($stat == '0') {
                                   $status = 'Request Raised';
                                   $color = 'color:Orange';
                                   } else {
                                      $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                      $color = 'color:green';
                                   }

                $output .= '<b style="' . $color . '">' . $status . '</b>
                          </td>
                          <td>';
                              $empid    = $fetch->created_by; 
                               $url      = "asset/asset_panel/stock_list_appr.php";
                               $menuid   = getMenuById($con, $url);
                               $deptid   = getdeptid($con, $empid);
                               $stage_no = $fetch->stage;
                               $stat     = $fetch->status; 
                               if ($stat == 0 || $stat == 2) {
                                   $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                   $color = 'color:Red';
                               } else {
                                   $data = statuswithother($con, ' asset_stock_entry_msg_dtls', 'stock_entry_id', $fetch->id, $stat, 'approved_by');
                                   $color = 'color:Green';
                               } 

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>
                          </td>
                          <td>'.'Not'. 'Assigned'.'</td>
                           <td class="text-center viewp">';
                           //$app_status = $fetch->status;
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                            if($fetch->status == 0 && $fetch->created_by == $sessionid) { 
                            
               $output .= '<a href="stock_list_recheck.php?id='. $fetch->id .'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                             } 

                $output .= '<a href="view_stock.php?id=' . $fetch->id . '">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                         </td>
                             
                            
                      </tr>';
            }
      }
}


if ($pageName == "stock_entry_appr") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
       //  $url = 'asset/asset_panel/stock_list_appr.php';
       //  $menuid = getMenuById($con,$url);
       //  $stage_no=$fetch->stage;

       // $stat = $fetch->status;

       // $createddate = $fetch->created_on;

       // $created_by=$fetch->created_by;

       // $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");

       // $getapproval=mysqli_fetch_object($approval_sqry);
       // $parent_id = $getapproval->id;

       // $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

       // $stage_number = mysqli_num_rows($approval_sqrydtls1);

       // if($stage_number==0){
       //     $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
       //     $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
       //     $dtls_emp_type = $getapproval_final->emp_type;
       // }else{
       //     $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

       //     $getapproval_emp=mysqli_fetch_object($approval_emp);

       //     $dtls_emp_type = $getapproval_emp->emp_type;

       // }
       // $dept_id=getdeptid($con,$created_by);

       // $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
       // $appr_arr=explode(",",$approvar);
       // $emp_id = $_SESSION['ERP_SESS_ID'];
       // if(in_array($emp_id,$appr_arr)){
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->auto_serial . '</td>
                             <td>' . $fetch->serial_no . '</td>
                             <td>' . $fetch->description . '</td>
                              <td>';
                                if( $fetch->aset_category != '') {
                                $aset_category = $fetch->aset_category;
                                $output .=  $aset_category ;
                                } 
                                $output .= '</td>
                                <td>';
                                if( $fetch->aset_subcatagory != '') {
                                $aset_subcatagory = $fetch->aset_subcatagory;
                                $output .=  $aset_subcatagory;
                                } 
                                $output .= '</td>
                                <td>' . $fetch->date_purchase . '</td>
                                <td>' . $fetch->supplier . '</td>
                                <td>' . $fetch->inv_no . '</td>
                                <td>' . $fetch->qty . '</td>
                                <td>';
                                $serial = $fetch->item_name;
                                $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;

                                if(mysqli_num_rows($ass_data) > 0) {
                                    while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                    $output .=  $fetch_ass_data->name;
                                    }
                                  }
                                $output .= '</td>
                                <td>' . $fetch->godowo . '</td>
                               <td></td>
                             <td></td>
                             <td>';
                                   $stage_no  = $fetch->stage;
                                   $stat      = $fetch->status;
                                   $url       = 'asset/asset_panel/stock_list_appr.php';
                                   $menuid    = getMenuById($con,$url);// provide menu id
                                   $table     = "asset_stock_entry_msg_dtls";//details table name
                                   $fieldname = "stock_entry_id";// parent id coulmn name in details table
                                   $refid     = $fetch->id;//parent id of main table
                                   $refcolmn  = "app_status";
                                   $getfield  ="stage_remark";//to fetch approved by id from details table
                                   if ($stat == '0') {
                                   $status = 'Request Raised';
                                   $color = 'color:Orange';
                                   } else {
                                      $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                      $color = 'color:green';
                                   }

                $output .= '<b style="' . $color . '">' . $status . '</b>
                          </td>
                          <td>';
                              $empid    = $fetch->created_by; 
                               $url      = "asset/asset_panel/stock_list_appr.php";
                               $menuid   = getMenuById($con, $url);
                               $deptid   = getdeptid($con, $empid);
                               $stage_no = $fetch->stage;
                               $stat     = $fetch->status; 
                               if ($stat == 0 || $stat == 2) {
                                   $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                   $color = 'color:Red';
                               } else {
                                   $data = statuswithother($con, ' asset_stock_entry_msg_dtls', 'stock_entry_id', $fetch->id, $stat, 'approved_by');
                                   $color = 'color:Green';
                               } 

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>
                          </td>
                          <td>'.'Not'. 'Assigned'.'</td>
                           <td class="text-center viewp">';
                           //$app_status = $fetch->status;
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                            if($fetch->status == 0 && $fetch->created_by == $sessionid) { 
                            
               $output .= '<a href="stock_list_recheck.php?id='. $fetch->id .'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                             } 
                             if($fetch->status == 3 && $fetch->created_by == $sessionid) { 
                            
               $output .= '<a href="stock_list_recheck.php?id='. $fetch->id .'">  <button type="button"  btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Recheck</button></a>';
                             } 

                $output .= '<a href="view_stock_report.php?id=' . $fetch->id . '">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                         </td>
                             
                            
                      </tr>';
            }
      }
}
//}


if ($pageName == "field_dtls" && $tabValue == 1) {
    if ($total_data > 0) {
        $i = $start + 1;

        while ($fetch = mysqli_fetch_object($statement)) {
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND status = 1 ORDER BY id DESC LIMIT 1");

            while ($fetchStatus = mysqli_fetch_object($latestStatus)) {
                $output .= '<tr>
                                <td>' . $i++ . '</td>
                                <td>' . $fetch->subtypenm . '</td>
                                <td>' . $fetchStatus->created_on . '</td>
                                <td>';
                                  
                                  $createdby=$fetchStatus->created_by;
                                  $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                  $empdtlsm = mysqli_fetch_object($empdetailsm);
                                  $output .= $empdtlsm->fullname .  '</td>
                                <td>';

                                $stage_no = $fetchStatus->aprvl_stage;
                                $stat = $fetchStatus->status;
                                $url = 'asset/asset_panel/asset_field_appr.php';
                                $menuid = getMenuById($con, $url); // provide menu id
                                $table = "aset_feild_msg_dtls"; // details table name
                                $fieldname = "feild_id"; // parent id column name in details table
                                $refid = $fetchStatus->id; // parent id of the main table
                                $refcolmn = "app_status";
                                $getfield = "stage_remark"; // to fetch approved by id from details table
                                if ($stat == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color:Orange';
                                } else {
                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                    $color = 'color:green';
                                }
                                $output .= '<b style="' . $color . '">' . $status . '</b>';
                                $output .= '</td>
                                                <td>';

                                $empid = $fetchStatus->created_by;
                                $url = "asset/asset_panel/asset_field_appr.php";
                                $menuid = getMenuById($con, $url);
                                $deptid = getdeptid($con, $empid);
                                $stage_no = $fetchStatus->aprvl_stage;
                                $stat = $fetchStatus->status;

                                if ($stat == 0 || $stat == 2) {
                                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                    $color = 'color:Red';
                                } else {
                                    $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $fetchStatus->id, $stat, 'approved_by');
                                    $color = 'color:Green';
                                }

                                $output .= '<span style="' . $color . '"><b>' . $data . '</b>';
                                $output .= '</td>
                                                <td class="text-center viewp">';

                                //$app_status = $fetch->status;
                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                if ($fetchStatus->status == 0 && $fetchStatus->created_by == $sessionid) {
                                    $output .= '<a href="asset_field_creation_edit.php?id=' . $fetchStatus->sub_type_id . '&rid=' . $fetchStatus->id . '">
                                                    <button type="button" class="btn btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                                </a>';
                                }

                                $output .= '<a href="asset_field_dtls_view.php?id=' . $fetch->sub_type_id . '">
                                                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                                            </a>
                                            </td>
                                            </tr>';
            }
        }
    }
}

if ($pageName == "field_dtls" && $tabValue == 6) {
    if ($total_data > 0) {
        $i = $start + 1;

        while ($fetch = mysqli_fetch_object($statement)) {
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND status = 6 ORDER BY id DESC LIMIT 1");

            while ($fetchStatus = mysqli_fetch_object($latestStatus)) {
                $output .= '<tr>
                                <td>' . $i++ . '</td>
                                <td>' . $fetch->subtypenm . '</td>
                                <td>' . $fetchStatus->created_on . '</td>
                                <td>';
                                  
                                  $createdby=$fetchStatus->created_by;
                                  $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                  $empdtlsm = mysqli_fetch_object($empdetailsm);
                                  $output .= $empdtlsm->fullname .  '</td>
                                <td>';

                                $stage_no = $fetchStatus->aprvl_stage;
                                $stat = $fetchStatus->status;
                                $url = 'asset/asset_panel/asset_field_appr.php';
                                $menuid = getMenuById($con, $url); // provide menu id
                                $table = "aset_feild_msg_dtls"; // details table name
                                $fieldname = "feild_id"; // parent id column name in details table
                                $refid = $fetchStatus->id; // parent id of the main table
                                $refcolmn = "app_status";
                                $getfield = "stage_remark"; // to fetch approved by id from details table
                                if ($stat == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color:Orange';
                                } else {
                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                    $color = 'color:green';
                                }
                                $output .= '<b style="' . $color . '">' . $status . '</b>';
                                $output .= '</td>
                                                <td>';

                                $empid = $fetchStatus->created_by;
                                $url = "asset/asset_panel/asset_field_appr.php";
                                $menuid = getMenuById($con, $url);
                                $deptid = getdeptid($con, $empid);
                                $stage_no = $fetchStatus->aprvl_stage;
                                $stat = $fetchStatus->status;

                                if ($stat == 0 || $stat == 2) {
                                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                    $color = 'color:Red';
                                } else {
                                    $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $fetchStatus->id, $stat, 'approved_by');
                                    $color = 'color:Green';
                                }

                                $output .= '<span style="' . $color . '"><b>' . $data . '</b>';
                                $output .= '</td>
                                                <td class="text-center viewp">';

                                //$app_status = $fetch->status;
                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                if ($fetchStatus->status == 0 && $fetchStatus->created_by == $sessionid) {
                                    $output .= '<a href="asset_field_creation_edit.php?id=' . $fetchStatus->sub_type_id . '&rid=' . $fetchStatus->id . '">
                                                    <button type="button" class="btn btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                                </a>';
                                }

                                $output .= '<a href="asset_field_dtls_view.php?id=' . $fetch->sub_type_id . '">
                                                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                                            </a>
                                            </td>
                                            </tr>';
            }
        }
    }
}

if ($pageName == "field_dtls" && $tabValue == 10) {
    if ($total_data > 0) {
        $i = $start + 1;

        while ($fetch = mysqli_fetch_object($statement)) {
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' ORDER BY id DESC LIMIT 1");

            while ($fetchStatus = mysqli_fetch_object($latestStatus)) {
                $output .= '<tr>
                                <td>' . $i++ . '</td>
                                <td>' . $fetch->subtypenm . '</td>
                                <td>' . $fetchStatus->created_on . '</td>
                                <td>';
                                  
                                  $createdby=$fetchStatus->created_by;
                                  $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                  $empdtlsm = mysqli_fetch_object($empdetailsm);
                                  $output .= $empdtlsm->fullname .  '</td>
                                <td>';

                                $stage_no = $fetchStatus->aprvl_stage;
                                $stat = $fetchStatus->status;
                                $url = 'asset/asset_panel/asset_field_appr.php';
                                $menuid = getMenuById($con, $url); // provide menu id
                                $table = "aset_feild_msg_dtls"; // details table name
                                $fieldname = "feild_id"; // parent id column name in details table
                                $refid = $fetchStatus->id; // parent id of the main table
                                $refcolmn = "app_status";
                                $getfield = "stage_remark"; // to fetch approved by id from details table
                                if ($stat == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color:Orange';
                                } else {
                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                    $color = 'color:green';
                                }
                                $output .= '<b style="' . $color . '">' . $status . '</b>';
                                $output .= '</td>
                                                <td>';

                                $empid = $fetchStatus->created_by;
                                $url = "asset/asset_panel/asset_field_appr.php";
                                $menuid = getMenuById($con, $url);
                                $deptid = getdeptid($con, $empid);
                                $stage_no = $fetchStatus->aprvl_stage;
                                $stat = $fetchStatus->status;

                                if ($stat == 0 || $stat == 2) {
                                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                    $color = 'color:Red';
                                } else {
                                    $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $fetchStatus->id, $stat, 'approved_by');
                                    $color = 'color:Green';
                                }

                                $output .= '<span style="' . $color . '"><b>' . $data . '</b>';
                                $output .= '</td>
                                                <td class="text-center viewp">';

                                //$app_status = $fetch->status;
                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                if ($fetchStatus->status == 0 && $fetchStatus->created_by == $sessionid) {
                                    $output .= '<a href="asset_field_creation_edit.php?id=' . $fetchStatus->sub_type_id . '&rid=' . $fetchStatus->id . '">
                                                    <button type="button" class="btn btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                                </a>';
                                }

                                $output .= '<a href="asset_field_dtls_view.php?id=' . $fetch->sub_type_id . '">
                                                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                                            </a>
                                            </td>
                                            </tr>';
            }
        }
    }
}


if ($pageName == "field_dtls_pending" && $tabValue == 0) {
    if ($total_data > 0) {
        $i = $start + 1;

        while ($fetch = mysqli_fetch_object($statement)) {
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND ( status = '0' OR status = '2') ORDER BY id DESC LIMIT 1");

            while ($fetchStatus = mysqli_fetch_object($latestStatus)) {
                $url = 'asset/asset_panel/asset_field_appr.php';
                $menuid = getMenuById($con,$url);
                $stage_no=$fetchStatus->aprvl_stage;

                $stat = $fetchStatus->status;
                
                $createddate = $fetchStatus->created_on;
               
                $created_by=$fetchStatus->created_by;
                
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
                $output .= '<tr>
                                <td>' . $i++ . '</td>
                                <td>' . $fetch->subtypenm . '</td>
                                <td>' . $fetchStatus->created_on . '</td>
                                <td>';
                                  
                                  $createdby=$fetchStatus->created_by;
                                  $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                  $empdtlsm = mysqli_fetch_object($empdetailsm);
                                  $output .= $empdtlsm->fullname .  '</td>
                                <td>';

                                $stage_no = $fetchStatus->aprvl_stage;
                                $stat = $fetchStatus->status;
                                $url = 'asset/asset_panel/asset_field_appr.php';
                                $menuid = getMenuById($con, $url); // provide menu id
                                $table = "aset_feild_msg_dtls"; // details table name
                                $fieldname = "feild_id"; // parent id column name in details table
                                $refid = $fetchStatus->id; // parent id of the main table
                                $refcolmn = "app_status";
                                $getfield = "stage_remark"; // to fetch approved by id from details table
                                if ($stat == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color:Orange';
                                } else {
                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                    $color = 'color:green';
                                }
                                $output .= '<b style="' . $color . '">' . $status . '</b>';
                                $output .= '</td>
                                                <td>';

                                $empid = $fetchStatus->created_by;
                                $url = "asset/asset_panel/asset_field_appr.php";
                                $menuid = getMenuById($con, $url);
                                $deptid = getdeptid($con, $empid);
                                $stage_no = $fetchStatus->aprvl_stage;
                                $stat = $fetchStatus->status;

                                if ($stat == 0 || $stat == 2) {
                                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                    $color = 'color:Red';
                                } else {
                                    $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $fetchStatus->id, $stat, 'approved_by');
                                    $color = 'color:Green';
                                }

                                $output .= '<span style="' . $color . '"><b>' . $data . '</b>';
                                $output .= '</td>
                                              <td class="text-center viewp">';
                  //$app_status = $fetch->status;
                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = $fetch->sub_type_id ORDER BY id DESC LIMIT 1");
                  $fetchStatus = mysqli_fetch_object($latestStatus);
                  if($fetchStatus->status == 3 && $fetchStatus->created_by == $sessionid){

                      $output .= '<a href="asset_field_creation_edit.php?id=' . $fetchStatus->sub_type_id . '&rid='.$fetchStatus->id.'">  <button type="button" class="btn btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                  }
              
                  $output .= '<a href="asset_field_creation_view.php?id=' . $fetch->sub_type_id . '&xid='.$fetchStatus->id.'&sub_type_id='.$fetchStatus->sub_type_id.'">
                      <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                      </td>
                      </tr>';
                                       
            }
        }
    }
}
}


if ($pageName == "field_dtls_pending" && $tabValue == 3) {
    if ($total_data > 0) {
        $i = $start + 1;

        while ($fetch = mysqli_fetch_object($statement)) {
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND status = 3 ORDER BY id DESC LIMIT 1");

            while ($fetchStatus = mysqli_fetch_object($latestStatus)) {
                $output .= '<tr>
                                <td>' . $i++ . '</td>
                                <td>' . $fetch->subtypenm . '</td>
                                <td>' . $fetchStatus->created_on . '</td>
                                <td>';
                                  
                                  $createdby=$fetchStatus->created_by;
                                  $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                  $empdtlsm = mysqli_fetch_object($empdetailsm);
                                  $output .= $empdtlsm->fullname .  '</td>
                                <td>';

                                $stage_no = $fetchStatus->aprvl_stage;
                                $stat = $fetchStatus->status;
                                $url = 'asset/asset_panel/asset_field_appr.php';
                                $menuid = getMenuById($con, $url); // provide menu id
                                $table = "aset_feild_msg_dtls"; // details table name
                                $fieldname = "feild_id"; // parent id column name in details table
                                $refid = $fetchStatus->id; // parent id of the main table
                                $refcolmn = "app_status";
                                $getfield = "stage_remark"; // to fetch approved by id from details table
                                if ($stat == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color:Orange';
                                } else {
                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                    $color = 'color:green';
                                }
                                $output .= '<b style="' . $color . '">' . $status . '</b>';
                                $output .= '</td>
                                                <td>';

                                $empid = $fetchStatus->created_by;
                                $url = "asset/asset_panel/asset_field_appr.php";
                                $menuid = getMenuById($con, $url);
                                $deptid = getdeptid($con, $empid);
                                $stage_no = $fetchStatus->aprvl_stage;
                                $stat = $fetchStatus->status;

                                if ($stat == 0 || $stat == 2) {
                                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                    $color = 'color:Red';
                                } else {
                                    $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $fetchStatus->id, $stat, 'approved_by');
                                    $color = 'color:Green';
                                }

                                $output .= '<span style="' . $color . '"><b>' . $data . '</b>';
                                $output .= '</td>
                                               <td class="text-center viewp">';
                  //$app_status = $fetch->status;
                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = $fetch->sub_type_id ORDER BY id DESC LIMIT 1");
                  $fetchStatus = mysqli_fetch_object($latestStatus);
                  if($fetchStatus->status == 3 && $fetchStatus->created_by == $sessionid){

                      $output .= '<a href="asset_field_creation_edit.php?id=' . $fetchStatus->sub_type_id . '&rid='.$fetchStatus->id.'">  <button type="button" class="btn btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                  }
              
                  $output .= '<a href="asset_field_creation_view.php?id=' . $fetch->sub_type_id . '&xid='.$fetchStatus->id.'&sub_type_id='.$fetchStatus->sub_type_id.'">
                      <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                      </td>
                      </tr>';
            }
        }
    }
}


if ($pageName == "field_dtls_pending" && $tabValue == 4) {
    if ($total_data > 0) {
        $i = $start + 1;

        while ($fetch = mysqli_fetch_object($statement)) {
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND status = 4 ORDER BY id DESC LIMIT 1");

            while ($fetchStatus = mysqli_fetch_object($latestStatus)) {
                $output .= '<tr>
                                <td>' . $i++ . '</td>
                                <td>' . $fetch->subtypenm . '</td>
                                <td>' . $fetchStatus->created_on . '</td>
                                <td>';
                                  
                                  $createdby=$fetchStatus->created_by;
                                  $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                  $empdtlsm = mysqli_fetch_object($empdetailsm);
                                  $output .= $empdtlsm->fullname .  '</td>
                                <td>';

                                $stage_no = $fetchStatus->aprvl_stage;
                                $stat = $fetchStatus->status;
                                $url = 'asset/asset_panel/asset_field_appr.php';
                                $menuid = getMenuById($con, $url); // provide menu id
                                $table = "aset_feild_msg_dtls"; // details table name
                                $fieldname = "feild_id"; // parent id column name in details table
                                $refid = $fetchStatus->id; // parent id of the main table
                                $refcolmn = "app_status";
                                $getfield = "stage_remark"; // to fetch approved by id from details table
                                if ($stat == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color:Orange';
                                } else {
                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                    $color = 'color:green';
                                }
                                $output .= '<b style="' . $color . '">' . $status . '</b>';
                                $output .= '</td>
                                                <td>';

                                $empid = $fetchStatus->created_by;
                                $url = "asset/asset_panel/asset_field_appr.php";
                                $menuid = getMenuById($con, $url);
                                $deptid = getdeptid($con, $empid);
                                $stage_no = $fetchStatus->aprvl_stage;
                                $stat = $fetchStatus->status;

                                if ($stat == 0 || $stat == 2) {
                                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                    $color = 'color:Red';
                                } else {
                                    $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $fetchStatus->id, $stat, 'approved_by');
                                    $color = 'color:Green';
                                }

                                $output .= '<span style="' . $color . '"><b>' . $data . '</b>';
                                $output .= '</td>
                                                <td class="text-center viewp">';
                  //$app_status = $fetch->status;
                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = $fetch->sub_type_id ORDER BY id DESC LIMIT 1");
                  $fetchStatus = mysqli_fetch_object($latestStatus);
                  if($fetchStatus->status == 3 && $fetchStatus->created_by == $sessionid){

                      $output .= '<a href="asset_field_creation_edit.php?id=' . $fetchStatus->sub_type_id . '&rid='.$fetchStatus->id.'">  <button type="button" class="btn btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                  }
              
                  $output .= '<a href="asset_field_creation_view.php?id=' . $fetch->sub_type_id . '&xid='.$fetchStatus->id.'&sub_type_id='.$fetchStatus->sub_type_id.'">
                      <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                      </td>
                      </tr>';
            }
        }
    }
}

if ($pageName == "maintenance_dtls") {
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->xdate . '</td>
                             <td>' . $fetch->asset_req_no . '</td>
                             <td>' . $fetch->fullname . '</td>
                             <td>';
                                   $stage_no  = $fetch->xstage;
                                  $stat      = $fetch->xstatus;
                                  $url       = 'asset/asset_panel/maintenance_list.php';
                                  $menuid    = getMenuById($con,$url);// provide menu id
                                  $table     = "aset_req_to";//details table name
                                  $fieldname = "req_id";// parent id coulmn name in details table
                                  $refid     = $fetch->xid;//parent id of main table
                                  $refcolmn  = "status";
                                  $getfield  ="stage_remark";//to fetch approved by id from details table
                                  if ($stat == '0') {
                                  $status = 'Request Raised';
                                  $color = 'color:Orange';
                                 } else {
                                     $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                     $color = 'color:green';
                                  }

                $output .= '<b style="' . $color . '">' . $status . '</b>
                          </td>
                          <td>';
                            $empid = $fetch->req_by; 
                             $url = "asset/asset_panel/maintenance_list.php";
                             $menuid = getMenuById($con, $url);
                             $deptid = getdeptid($con, $empid);
                             $stage_no = $fetch->xstage;
                             $stat = $fetch->xstatus; 
                             if ($stat == 0 || $stat == 2) {
                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                 $color = 'color:Red';
                            } else {
                                 $data = statuswithother($con, 'aset_req_to', 'req_id', $fetch->xid, $stat, 'req_by');
                                 $color = 'color:Green';
                            } 

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>
                          </td>
                           <td class="text-center viewp">';
                           //$app_status = $fetch->status;
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                            if($fetch->xstatus == 0 && $fetch->xreqby == $sessionid) { 
                            
               $output .= '<a href="maintenance_edit.php?id='. $fetch->xid .'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                             } 

               $output .= '<a href="maintenance_dtls_view.php?id=' . $fetch->xid . '&a_id='.$fetch->asset_id.'">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                         </td>
                             
                            
                      </tr>';
            }
      }
}


if ($pageName == "maintenance_pending") {
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->xdate . '</td>
                             <td>' . $fetch->asset_req_no . '</td>
                             <td>' . $fetch->fullname . '</td>
                             <td>';
                                   $stage_no  = $fetch->xstage;
                                  $stat      = $fetch->xstatus;
                                  $url       = 'asset/asset_panel/maintenance_list.php';
                                  $menuid    = getMenuById($con,$url);// provide menu id
                                  $table     = "aset_req_to";//details table name
                                  $fieldname = "req_id";// parent id coulmn name in details table
                                  $refid     = $fetch->xid;//parent id of main table
                                  $refcolmn  = "status";
                                  $getfield  ="stage_remark";//to fetch approved by id from details table
                                  if ($stat == '0') {
                                  $status = 'Request Raised';
                                  $color = 'color:Orange';
                                 } else {
                                     $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                     $color = 'color:green';
                                  }

                $output .= '<b style="' . $color . '">' . $status . '</b>
                          </td>
                          <td>';
                              $empid = $fetch->req_by;
                             $url = "asset/asset_panel/maintenance_list.php";
                             $menuid = getMenuById($con, $url);
                             $deptid = getdeptid($con, $empid);

                             $stage_no = $fetch->xstage;

                             $stat = $fetch->xstatus; 


                             if ($stat == 0 || $stat == 2) {
                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                 $color = 'color:Red';
                            } else {
                                 $data = statuswithother($con, 'aset_req_to', 'req_id', $fetch->xid, $stat, 'req_by');
                                 $color = 'color:Green';
                            } 

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>
                          </td>
                           <td class="text-center viewp">';
                           //$app_status = $fetch->status;
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                            if($fetch->xstatus == 3 && $fetch->xreqby == $sessionid) { 
                            
               $output .= '<a href="maintenance_edit.php?id='. $fetch->xid .'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                             } 

                $output .= '<a href="maintenance_view.php?id=' . $fetch->xid . '&a_id='.$fetch->asset_id.'">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                         </td>
                             
                            
                      </tr>';
            }
      }
}


if ($pageName == "stock_assign_dtls") {
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->auto_serial . '</td>
                             <td>' . $fetch->serial_no . '</td>
                             <td>' . $fetch->description . '</td>
                             <td>' . $fetch->date_purchase . '</td>
                             <td>';
                                $serial = $fetch->auto_serial;
                                $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;

                                    if (mysqli_num_rows($ass_data) > 0) {
                                        while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                    $output .=  $fetch_ass_data->project_site;
                                    }
                                  }
                                $output .= '</td>
                                <td>';
                                $serial = $fetch->auto_serial;
                                $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                                
                                    if (mysqli_num_rows($ass_data) > 0) {
                                        while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                    $output .=  $fetch_ass_data->fullname;
                                    }
                                  }
                                $output .= '</td>
                                <td>';
                                $serial = $fetch->auto_serial;
                                $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                                
                                    if (mysqli_num_rows($ass_data) > 0) {
                                        while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                    $output .=  $fetch_ass_data->assaign_dt;
                                    }
                                  }
                                $output .= '</td>
                           <td class = "text-center">';
                        $serial = $fetch->auto_serial;
                        $id = $fetch->xid;
                        $ass_data = mysqli_query($con, "SELECT x.*, x.id as xid, y.*, y.id as yid FROM aset_stock_entry x, aset_stock_assaignment y WHERE y.asset_no = '$serial' AND y.id = '$id' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1");

                        if (mysqli_num_rows($ass_data) > 0) {
                            while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                $stage_no = $fetch_ass_data->stage;
                                $stat = $fetch_ass_data->appr_status;
                                $url = 'asset/asset_panel/stock_assign.php';
                                $menuid = getMenuById($con, $url); // provide menu id
                                $table = "aset_stock_assign_msg_dtls"; // details table name
                                $fieldname = "stock_assign_id"; // parent id column name in details table
                                $refid = $fetch_ass_data->id; // parent id of the main table
                                $refcolmn = "app_status";
                                $getfield = "stage_remark"; // to fetch approved by id from details table

                                if ($stat == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color: Orange';
                                } else {
                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                    $color = 'color: green';
                                }

                                $output .= '<b style="' . $color . '">' . $status . '</b>';
                            }
                        }

                        $output .= '</td>
                          <td>';
                           $serial = $fetch->auto_serial;
                             $id = $fetch->xid;
                             $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_stock_assaignment y WHERE y.asset_no = '$serial' AND y.id = '$id' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                                       
                                if (mysqli_num_rows($ass_data) > 0) {
                                while ($fetch_ass_data = mysqli_fetch_object($ass_data)) { 
                            $empid    = $fetch_ass_data->created_by; 
                             $url      = "asset/asset_panel/stock_assign.php";
                             $menuid   = getMenuById($con, $url);
                             $deptid   = getdeptid($con, $empid);
                             $stage_no = $fetch_ass_data->stage; 
                             $stat     = $fetch_ass_data->appr_status; 
                             if ($stat == 0 || $stat == 2) {
                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                 $color = 'color:Red';
                             } else {
                                 $data = statuswithother($con, ' aset_stock_assign_msg_dtls', 'stock_assign_id', $fetch_ass_data->id, $stat, 'approved_by');
                                 $color = 'color:Green';
                             } 

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>';
            }
        }
        $output .= '</td>

                           <td class="text-center viewp">';
                        //$app_status = $fetch->status;
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $serial = $fetch->auto_serial;
                        $id = $fetch->xid;
                        $ass_data = mysqli_query($con, "SELECT x.*, x.id as xid, y.*, y.id as yid FROM aset_stock_entry x, aset_stock_assaignment y WHERE y.asset_no = '$serial' AND y.id = '$id' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1");

                        if (mysqli_num_rows($ass_data) > 0) {
                            while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                $output .= '<a href="manage_stock_assign_view.php?aset_no=' . $fetch->asset_no . '&id=' . $fetch_ass_data->yid . '">
                                            <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                                        </a>';
                            }
                        }
                         $recovery_date = $fetch_ass_data->recovery_date;
                           //echo "$recovery_date";
                           if (($_SESSION['ERP_SESS_ID'] == 55) && ($recovery_date !='0000-00-00')){
                            $output .= '<a href="add_assetno.php?aset_no=' . $fetch->asset_no . '">
                                            <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-list-check"></i> Manage</button>
                                        </a>';
                            }

                        $output .= '</td>
                             
                            
                      </tr>';
            }
      }
}


if ($pageName == "stock_assign_pending") {
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
            // $url = 'asset/asset_panel/stock_assign.php';
            // $menuid = getMenuById($con,$url);
            // $stage_no=$fetch->xstage;
            // $stat = $fetch->appr_status;
            // $createddate = $fetch->xcreated;
            // $created_by=$fetch->xcreatedby;
            // $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");

            // $getapproval=mysqli_fetch_object($approval_sqry);
            // $parent_id = $getapproval->id;
            // $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
            // $stage_number = mysqli_num_rows($approval_sqrydtls1);
            // if($stage_number==0){
            //     $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
            //     $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
            //     $dtls_emp_type = $getapproval_final->emp_type;
            // }else{
            //     $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
            //     $getapproval_emp=mysqli_fetch_object($approval_emp);
            //     $dtls_emp_type = $getapproval_emp->emp_type;
            // }
            // $dept_id=getdeptid($con,$created_by);

            // $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);

            // $appr_arr=explode(",",$approvar);
            // $emp_id = $_SESSION['ERP_SESS_ID'];
            // if(in_array($emp_id,$appr_arr)){            
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->auto_serial . '</td>
                             <td>' . $fetch->serial_no . '</td>
                             <td>' . $fetch->description . '</td>
                             <td>' . $fetch->date_purchase . '</td>
                             <td>';
                                $serial = $fetch->auto_serial;
                                $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;

                                    if (mysqli_num_rows($ass_data) > 0) {
                                        while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                    $output .=  $fetch_ass_data->project_site;
                                    }
                                  }
                                $output .= '</td>
                                <td>';
                                $serial = $fetch->auto_serial;
                                $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                                
                                    if (mysqli_num_rows($ass_data) > 0) {
                                        while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                    $output .=  $fetch_ass_data->fullname;
                                    }
                                  }
                                $output .= '</td>
                                <td>';
                                $serial = $fetch->auto_serial;
                                $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                                
                                    if (mysqli_num_rows($ass_data) > 0) {
                                        while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                    $output .=  $fetch_ass_data->assaign_dt;
                                    }
                                  }
                                $output .= '</td>
                           <td>';
                        $serial = $fetch->auto_serial;
                        $id = $fetch->xid;
                        $ass_data = mysqli_query($con, "SELECT x.*, x.id as xid, y.*, y.id as yid FROM aset_stock_entry x, aset_stock_assaignment y WHERE y.asset_no = '$serial' AND y.id = '$id' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1");

                        if (mysqli_num_rows($ass_data) > 0) {
                            while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                $stage_no = $fetch_ass_data->stage;
                                $stat = $fetch_ass_data->appr_status;
                                $url = 'asset/asset_panel/stock_assign.php';
                                $menuid = getMenuById($con, $url); // provide menu id
                                $table = "aset_stock_assign_msg_dtls"; // details table name
                                $fieldname = "stock_assign_id"; // parent id column name in details table
                                $refid = $fetch_ass_data->id; // parent id of the main table
                                $refcolmn = "app_status";
                                $getfield = "stage_remark"; // to fetch approved by id from details table

                                if ($stat == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color: Orange';
                                } else {
                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                    $color = 'color: green';
                                }

                                $output .= '<b style="' . $color . '">' . $status . '</b>';
                            }
                        }

                        $output .= '</td>
                          <td>';
                           $serial = $fetch->auto_serial;
                             $id = $fetch->xid;
                             $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_stock_assaignment y WHERE y.asset_no = '$serial' AND y.id = '$id' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                                       
                                if (mysqli_num_rows($ass_data) > 0) {
                                while ($fetch_ass_data = mysqli_fetch_object($ass_data)) { 
                            $empid    = $fetch_ass_data->created_by; 
                             $url      = "asset/asset_panel/stock_assign.php";
                             $menuid   = getMenuById($con, $url);
                             $deptid   = getdeptid($con, $empid);
                             $stage_no = $fetch_ass_data->stage; 
                             $stat     = $fetch_ass_data->appr_status; 
                             if ($stat == 0 || $stat == 2) {
                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                 $color = 'color:Red';
                             } else {
                                 $data = statuswithother($con, ' aset_stock_assign_msg_dtls', 'stock_assign_id', $fetch_ass_data->id, $stat, 'approved_by');
                                 $color = 'color:Green';
                             } 

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>';
            }
        }
        $output .= '</td>

                           <td class="text-center viewp">';
                        //$app_status = $fetch->status;
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $serial = $fetch->auto_serial;
                        $id = $fetch->xid;
                        $ass_data = mysqli_query($con, "SELECT x.*, x.id as xid, y.*, y.id as yid FROM aset_stock_entry x, aset_stock_assaignment y WHERE y.asset_no = '$serial' AND y.id = '$id' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1");

                        if (mysqli_num_rows($ass_data) > 0) {
                            while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                $output .= '<a href="stock_assaign_view.php?aset_no=' . $fetch->asset_no . '&id=' . $fetch_ass_data->yid . '">
                                            <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                                        </a>';
                            }
                        }
                         
                        $output .= '</td>
                             
                            
                      </tr>';
            }
      }
}
//}


if ($pageName == "recovery_dtls") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->auto_serial . '</td>
                             <td>' . $fetch->recovery_date . '</td>
                             <td>' . $fetch->location . '</td>
                             <td>' . $fetch->description . '</td>
                             <td>' . $fetch->fullname . '</td>
                             <td>' . $fetch->quality . '</td>
                             <td>' . $fetch->reson . '</td>
                             <td>';
                                    $stage_no  = $fetch->stage_no;
                                    $stat      = $fetch->status;
                                    $url       = 'asset/asset_panel/recovery_list.php';
                                    $menuid    = getMenuById($con,$url);// provide menu id
                                    $table     = "aset_recovery_msg_dtls";//details table name
                                    $fieldname = "recovery_id";// parent id coulmn name in details table
                                    $refid     = $fetch->id;//parent id of main table
                                    $refcolmn  = "app_status";
                                    $getfield  ="stage_remark";//to fetch approved by id from details table
                                    if ($stat == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color:Orange';
                                   } else {
                                       $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                       $color = 'color:green';
                                    }

                $output .= '<b style="' . $color . '">' . $status . '</b>
                          </td>
                          <td>';
                                    $empid = $fetch->recovered_by; 
                                     $url = "asset/asset_panel/recovery_list.php";
                                     $menuid = getMenuById($con, $url);
                                     $deptid = getdeptid($con, $empid);
                                     $stage_no = $fetch->stage_no;
                                     $stat = $fetch->status; 
                                     //echo "<pre>";print_r($fetch);

                                     if ($stat == 0 || $stat == 2) {
                                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                         $color = 'color:Red';
                                    } else {
                                         $data = statuswithother($con, 'aset_recovery_msg_dtls', 'recovery_id', $fetch->id, $stat, 'approved_by');
                                         $color = 'color:Green';
                                    }

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>
                          </td>
                             <td class="text-center viewp">';
                           $app_status = $fetch->status;
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                           if($fetch->status == 0 && $fetch->created_by == $sessionid) { 
                           $output .= '<a href="recovery_recheck.php?id='. $fetch->id .'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                             } 

                            $output .= '<a href="recovery_dtls_view.php?id=' . $fetch->id . '">
                            <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                                     </td>
                                  </tr>';
            }
      }
}


if ($pageName == "recovery_appr") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
                // $url = 'asset/asset_panel/recovery_list.php';
                // $menuid = getMenuById($con,$url);
                // $stage_no=$fetch->stage_no;
                // $stat = $fetch->status;
                // $createddate = $fetch->recovered_on;
                // $created_by=$fetch->recovered_by;
                // $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
                // $getapproval=mysqli_fetch_object($approval_sqry);
                // $parent_id = $getapproval->id;
                // $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                // $stage_number = mysqli_num_rows($approval_sqrydtls1);
                // if($stage_number==0){
                //     $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                //     $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                //     $dtls_emp_type = $getapproval_final->emp_type;
                // }else{
                //     $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                //     $getapproval_emp=mysqli_fetch_object($approval_emp);
                //     $dtls_emp_type = $getapproval_emp->emp_type;
                // }
                // $dept_id=getdeptid($con,$created_by);
                // $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
                // $appr_arr=explode(",",$approvar);
                // $emp_id = $_SESSION['ERP_SESS_ID'];
                // if(in_array($emp_id,$appr_arr)){
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->auto_serial . '</td>
                             <td>' . $fetch->recovery_date . '</td>
                             <td>' . $fetch->location . '</td>
                             <td>' . $fetch->description . '</td>
                             <td>' . $fetch->fullname . '</td>
                             <td>' . $fetch->quality . '</td>
                             <td>' . $fetch->reson . '</td>
                             <td>';
                                    $stage_no  = $fetch->stage_no;
                                    $stat      = $fetch->status;
                                    $url       = 'asset/asset_panel/recovery_list.php';
                                    $menuid    = getMenuById($con,$url);// provide menu id
                                    $table     = "aset_recovery_msg_dtls";//details table name
                                    $fieldname = "recovery_id";// parent id coulmn name in details table
                                    $refid     = $fetch->id;//parent id of main table
                                    $refcolmn  = "app_status";
                                    $getfield  ="stage_remark";//to fetch approved by id from details table
                                    if ($stat == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color:Orange';
                                   } else {
                                       $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                       $color = 'color:green';
                                    }

                $output .= '<b style="' . $color . '">' . $status . '</b>
                          </td>
                          <td>';
                                    $empid = $fetch->recovered_by; 
                                     $url = "asset/asset_panel/recovery_list.php";
                                     $menuid = getMenuById($con, $url);
                                     $deptid = getdeptid($con, $empid);
                                     $stage_no = $fetch->stage_no;
                                     $stat = $fetch->status; 
                                     //echo "<pre>";print_r($fetch);

                                     if ($stat == 0 || $stat == 2) {
                                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                         $color = 'color:Red';
                                    } else {
                                         $data = statuswithother($con, 'aset_recovery_msg_dtls', 'recovery_id', $fetch->id, $stat, 'approved_by');
                                         $color = 'color:Green';
                                    }

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>
                          </td>
                             <td class="text-center viewp">';
                           $app_status = $fetch->status;
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                           if($fetch->status == 3 && $fetch->created_by == $sessionid) { 
                           $output .= '<a href="recovery_recheck.php?id='. $fetch->id .'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                             } 

                            $output .= '<a href="recovery_view.php?id=' . $fetch->id . '">
                            <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                                     </td>
                                  </tr>';
            }
      }
}
//}

   
   
//changes end here

$end = $limit * $page;
$string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($total_data/$limit);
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
