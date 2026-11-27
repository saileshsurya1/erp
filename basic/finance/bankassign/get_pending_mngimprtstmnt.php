<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
// require_once('../../auth.php');


error_reporting(E_ALL);
ini_set('display_errors', 1);

function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
   {
      $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
      while ($fetchs = mysqli_fetch_object($sqlqry)) 
      {
         $returnfld = $fetchs->$scrchfld;
      }
      return $returnfld;
   }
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
$tabName = $_POST['tabName'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
// echo $query;
// exit;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
$output33 = '';

if ($pageName == "pendingImport") {
    if($tabName == 'all'){
      if ($total_data > 0) {
            $url = "finance/bankassign/mngbankacc.php";
            $menuid = getMenuById($con, $url);
            $i = $start + 1;
            $mArray = [];
            $statement = mysqli_query($con, $query);
            if (!$statement) {
                  die("Error executing query: " . mysqli_error($con));
            }
            while ($fetch = mysqli_fetch_object($statement)) {
               
                    $stage_no = $fetch->current_aprvl_stage; //stage no 
                    $stat = $fetch->is_approved;
                    $request_amount = '';
                    $gettable = 'bnkimp_req_aprvl_msg';
                    $colfield1 = 'request_id';
                    $colfield2 = 'stat_msg_by';
                    $colfield3 = 'req_status';
                    $stageColumnHistory = 'reqaprvstg';
                    $created_by = $fetch->upload_by;
                    $dept_id = getdeptid($con, $created_by);
                    $project_id = '';
                    $subproj_id = '';
                    $cre_to = "";
                    $refid = $fetch->id;
                    $org_id = $fetch->orgnstn_id;
                    
                    $approvar = checkbutton($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refid, $colfield2, $colfield3, $created_by, $stageColumnHistory,$org_id);
                    $approverIds = explode(',', $approvar);
                    // echo $approvar;
                    // exit;
                    $sessionid = $_SESSION['ERP_SESS_ID'];
                    $fullname = $fetch->fullname;
                   if (in_array($sessionid, $approverIds)) {
                        $organ_name = !empty($fetch->orgnstn_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->orgnstn_id): 'Not Available'; 
                        $empid = $fetch->upload_by;
                        $dt = $fetch->upload_dt;
                        $datefomat = getdateformat($con); //D-M-Y
                        $req_dts = date($datefomat, strtotime($dt));
                        $stat = $fetch->is_approved;
                        if ($fetch->is_approved == 0) {
                                $approval_status = "<span style='font-weight: bold; color: #0ebaa2;'>Not Reviewed</span>";
                        }
                        else if ($fetch->is_approved == 1) {
                            $approval_status = "<span style='font-weight: bold; color: green;'>Approved</span>";
                        }
                        else {
                            $approval_status = "<span style='font-weight: bold; color: red;'>Rejected</span>";
                        }
                        if ($stat == '0') {
                            $status = 'Request Raised';
                            $color = 'color: Orange';
                        }elseif ($stat != '1') {
                                $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                                $color = 'color: Red';
                                $status = $status;
                        }elseif ($stat == '1') {
                                $status = 'Approved';
                                $color = 'color: green';
                        }
                        //$message = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
                        $deptid = getdeptid($con, $empid);
                        $stage_no = $fetch->current_aprvl_stage;
                        $prjid = '';
                        $sprjid = '';
                        $request_amount = '';
                        $dtlstable = "bnkimp_req_aprvl_msg";// history table name
                        $dtlsrefidcol = "request_id";// history table foreign key
                        $getfield_id ="stat_msg_by";// history table approval id store feild
                        $dtlsstatuscol = "req_status";// history table approval status
                        $tblid = "id";// primary key of main table
                        $refid = $fetch->id;
                        $stageColumnHistory = "reqaprvstg";
                        $org_id = $fetch->orgnstn_id;
                        if($stat == 0 || $stat == 2) {
                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid,$request_amount, $empid,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory,$org_id);
                        }else{
                            $data = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
                        }
                        $sPaRy = [
                              'sl' => $i,
                              'id' => $fetch->id,
                              'upload_date' => $req_dts,
                              'orgname' => $organ_name,
                              'accnum' => $fetch->accnm,
                              'fullname' => $fetch->fullname,
                              'upload_file' => $fetch->upload_file,
                              'status' => $status,
                              'status_details' => $data
                        ];
                        $mArray[] = $sPaRy;
                        $i++;
                  }
            }

            // Generate output rows
            $total_data = count($mArray);
        
            $l = $start + 1;
            for ($i = $start; $i < min($start + $limit, $total_data); $i++) {
                
                  $sArray = $mArray[$i];
                  $output .= '<tr>';
                  $output .= '<td class="text-center">' . $l . '</td>';
                  $output .= '<td class="text-center">' . $sArray['upload_date'] . '</td>';
                  $output .= '<td class="text-center">' . $sArray['orgname'] . '</td>';
                  $output .= '<td class="text-center">' . $sArray['accnum'] . '</td>';
                  $output .= '<td class="text-center">' . $sArray['fullname'] . '</td>';
                  $output .= '<td class="text-center"><a href="' . SITE_URL . '/basic/finance/excel_upload/' . $sArray['upload_file'] . '" download>' . $sArray['upload_file'] . '</a></td>';
                  $output .= '<td class="text-center"><span style="' . $color . '">' . $sArray['status'] . '</span></td>';
                  $output .= '<td class="text-center">'.$sArray['status_details'].'</td>';
                  $output .= '<td class="text-center">
                     <a href="' . SITE_URL . '/basic/finance/bankassign/vwstatement.php?id=' . $sArray['id'] . '"  style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                   </td>';
                  $l++;
                  
            }

            if ($total_data == 0) {
                  $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"There is no data available at this time. Please try again later!!"</b></td></tr>';
            }
      } else {
            $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"No data was found. Please try your request again!"</b></td></tr>';
      }
    }else if ($tabName == 'hld'){
      if ($total_data > 0) {
            $url = 'finance/bankassign/mngbankacc.php';
            $menuid = getMenuById($con, $url);

            $i = $start + 1;
           
            $statement = mysqli_query($con, $filter_query);
            if (!$statement) {
                  die("Error executing query: " . mysqli_error($con));
            }
            while ($fetch = mysqli_fetch_object($statement)) {
                  $approverarray = [];
                  $stage_no = $fetch->current_aprvl_stage;
                  $stat = $fetch->is_approved;
                  $url = "finance/bankassign/mngbankacc.php";
                  $menuid = getMenuById($con, $url);
                  $empid = $fetch->upload_by;
                  $deptid = getdeptid($con, $empid);
                  $prjid = '';
                  $sprjid = '';
                  $request_amount = '';
                  $dtlstable = "bnkimp_req_aprvl_msg";// history table name
                  $dtlsrefidcol = "request_id";// history table foreign key
                  $getfield_id ="stat_msg_by";// history table approval id store feild
                  $dtlsstatuscol = "req_status";// history table approval status
                  $tblid = "id";// primary key of main table
                  $refid = $fetch->id;
                  $stageColumnHistory = "reqaprvstg";
                  $organ_name = !empty($fetch->orgnstn_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->orgnstn_id): 'Not Available'; 
                    $dt = $fetch->upload_dt;
                    $datefomat = getdateformat($con); //D-M-Y
                    $req_dts = date($datefomat, strtotime($dt));
                  $SpStatusFun = getStsandStsdtlsStyle($stat);
                  $org_id = $fetch->orgnstn_id;
                   if ($stat == '0') {
                        $status = 'Request Raised';
                        $color = 'color: Orange';
                  }elseif ($stat == '6') {
                        $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                        $color = 'color: Red';
                        $status = $status;
                  }elseif ($stat != '1') {
                        $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                        $color = 'color: purple';
                        $status = $status;
                  }elseif ($stat == '1') {
                        $status = 'Approved';
                        $color = 'color: green';
                  }
                  if($stat == 0 || $stat == 2) {
                        $statusdetail =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid,$request_amount, $empid,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory,$org_id);
                  }else{
                        $statusdetail = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
                  }
                  $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td class="text-center">' . $req_dts . '</td>';
                $output .= '<td class="text-center">' . $organ_name . '</td>';
                $output .= '<td class="text-center wrap-text">' . $fetch->accnm . '</td>';
                $output .= '<td class="text-center wrap-text">' . $fetch->fullname . '</td>';
                $output .= '<td class="text-center"><a href="' . SITE_URL . '/basic/finance/excel_upload/' . $fetch->upload_file . '" download>' . $fetch->upload_file . '</a></td>';
                $output .= '<td class="text-center"><span style="' . $color . '">' . $status . '</span></td>';
                $output .= '<td class="text-center">'.$statusdetail.'</td>';
                $output .= '<td class="text-center">
                    <a href="' . SITE_URL . '/basic/finance/bankassign/vwstatement.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>';
                $output .= '</tr>';

                  $i++;
            }

            if ($total_data == 0) {
                  $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"There is no data available at this time. Please try again later!!"</b></td></tr>';
            }
      } else {
            $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"No data was found. Please try your request again!"</b></td></tr>';
      }
    }
}

//Pagination 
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
   if($total_links > 4){
      if($page < 5){
         for($count = 1; $count <= 5; $count++){
            $page_array[] = $count;
         }
         $page_array[] = '...';
         $page_array[] = $total_links;
      }else{
         $end_limit = $total_links - 5;
         if($page > $end_limit){
            $page_array[] = 1;
               $page_array[] = '...';
            for($count = $end_limit; $count <= $total_links; $count++){
               $page_array[] = $count;
            }
         }else{
            $page_array[] = 1;
               $page_array[] = '...';
            for($count = $page - 1; $count <= $page + 1; $count++){
               $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
         }
      }
   }else{
      for($count = 1; $count <= $total_links; $count++)
      {
         $page_array[] = $count;
      }
   }
   for($count = 0; $count < count($page_array); $count++){
      if($page == $page_array[$count]){
         $page_link .= '
         <li class="page-item active">
         <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
         </li>
         ';
         $previous_id = $page_array[$count] - 1;
         if($previous_id > 0){
            $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
         }else{
            $previous_link = '
            <li class="page-item disabled">
               <a class="page-link" href="#">Previous</a>
            </li>
            ';
         }
         $next_id = $page_array[$count] + 1;
         if($next_id >= $total_links){
            $next_link = '
            <li class="page-item disabled">
               <a class="page-link" href="#">Next</a>
            </li>
               ';
         }else{
            $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
         }
      }else{
         if($page_array[$count] == '...'){
            $page_link .= '
            <li class="page-item disabled">
               <a class="page-link" href="#">...</a>
            </li>
            ';
         }else{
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
   if($pageName == ""){$response["pgHtml"] = '';}
   else{$response["pgHtml"] = $output1;}
   echo json_encode($response);
?>