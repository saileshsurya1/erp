<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

// error_reporting(E_ALL);

// // Force errors to display directly on the web page
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');

if (session_id() == "") {
      session_start();
}

$query = $_POST['query'];
$limit = $_POST['limit'];
$pageName = $_POST['pageNam'];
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
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;

$output = '';
$output1 = '';
if($pageName == 'all' || $pageName == 'myreq'){
    if ($total_data > 0) {
        $url = "finance/CreditLimit/vw_credit_limit_req.php";
        $menuid = getMenuById($con, $url);
        
        $i = $start + 1;
        // <!--dynamic th Start 22-09-2026-->
        $stageColumnHistory = "stage";
        $dtlstable = "prj_credit_lmt_vndr_approve";
        $maxStage = getmaxStage($con, $dtlstable, $stageColumnHistory);
        // <!--dynamic th End 22-09-2026-->
        
        while ($fetch = mysqli_fetch_object($statement)) {
                $id=$fetch->id;
    
                $created_by=$fetch->created_by;
                $status = $fetch->status;
                $stageNo = $fetch->stage;
                
                $deptid = getdeptid($con, $created_by);
                $table = "prj_credit_lmt_vndr_approve";
                $fieldname = "prjm_id";
                $getfield = "sts_remark";
                $refid = $id;
                $refcolmn = "status";
                $gst_amount= $fetch->gst_amount;
                
                if ($status == 6) {
                    $stname = "Cancelled";
                    $data = statuswithother($con, 'prj_credit_lmt_vndr_approve', 'prjm_id', $id, $status, 'approve_by');
                    $ststyle = "canstyle";
                } else if ($status == 0) {
        
                    $data = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, $gst_amount, $created_by, 'prj_credit_lmt_vndr_approve', 'prjm_id', 'approve_by', 'status', 'id', $id, 'stage', '');

                    if ($data == '') {
                            $data = 'Not Available';
                    }
                    $stname = "Raised";
                    $ststyle = "penstyles";
                } else if ($status == 2) {
                    $data = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, $gst_amount, $created_by, 'prj_credit_lmt_vndr_approve', 'prjm_id', 'approve_by', 'status', 'id', $id, 'stage', '');
                    if ($data == '') {
                            $data = 'Not Available';
                    }
                    $stname = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    if ($stname == 'Not Available') {
                            $stname = "Passed-1";
                    }
                    $ststyle = "initialstyle";
                }else if ($status == 4) {
                    $data = statuswithother($con, 'prj_credit_lmt_vndr_approve', 'prjm_id', $id, $status, 'approve_by');
                    if ($data == '') {
                            $data = 'Not Available';
                    }
                    $stname = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    if ($stname == 'Not Available') {
                            $stname = "HOLD";
                    }
                    $ststyle = "initialstyle";
                }
                else if ($status == 1) {
                    $data = statuswithother($con, 'prj_credit_lmt_vndr_approve', 'prjm_id', $id, $status, 'approve_by');
                    $stname = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    if ($stname == 'Not Available') {
                            $stname = "Approved-1";
                    }
                    $ststyle = "appstyle";
                } else if ($status == 3) {
                    $data = statuswithother($con, 'prj_credit_lmt_vndr_approve', 'prjm_id', $id, $status, 'approve_by');

                    $stname = "Recheck Request";
                    $ststyle = "rchkstyles";
                }

                $SpStatusFun  = getStsandStsdtlsStyle($status);
                $ststyle = $SpStatusFun['ststyle'];
                $stsbatch = $SpStatusFun['stsbatch'];
                $detststyle = $SpStatusFun['detststyle'];
                $edit_html = '';
                
                // <!--dynamic th Start 22-09-2026-->
                $approver_array = getApprover_delay($con,'prj_credit_lmt_vndr_approve','prjm_id','status','stage','approve_by','approve_date',$id);
                // <!--dynamic th End 22-09-2026-->
            
                $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td>' . $fetch->vendor_name. '</td>';
                $output .= '<td class="text-center">' . $fetch->jo_no . '</td>';
                $output .= '<td class="text-right"> &#8377 ' .  $fetch->job_value . '</td>';
                $output .= '<td class="text-center">' . $fetch->vendor_credit_prcnt. ' &#37</td>';
                $output .= '<td class="text-right"> &#8377 ' . $fetch->gst_amount . '</td>';
                $output .= '<td class="text-center">' . $fetch->fullname . '</td>';
                $output .= '<td class="text-center">' . $fetch->created_on . '</td>';
                $output .= '<td class="text-center">' . $fetch->todt_Expdt . '</td>';

                $output .= '<td class="text-center fw-bold"><span class="' . $ststyle . ' ' . $stsbatch . '" style="width:100%">' . $stname . '</span></td>';
                $output .= '<td class="text-center ' . $detststyle . '">' . $data . '</td>';
                
                 // <!--dynamic th start 22-09-2026-->
                $output .= getApprover_delay_dynamic_td($approver_array, $maxStage);
                // <!--dynamic th End 22-09-2026-->


                $output .= '<td style="text-align:center">' . '<a href="vw_limit_req.php?id=' . $fetch->id . '&type=Joborder" style="text-decoration:none;" class="btn btn-success btn-xs mb-0 mr-1"><i class="fa-solid fa-eye"></i>View</a>' . $edit_html . '</td>';
                $output .= '</tr>';

                $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="14"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
    }
} else if ($pageName == 'mypen'){
    if ($total_data > 0) {
        $url = "finance/CreditLimit/vw_credit_limit_req.php";
        $menuid = getMenuById($con, $url);
        
        $i = $start + 1;
        $subarrays = array();
        $statement = mysqli_query($con, $query);
        while ($fetch = mysqli_fetch_object($statement)) {
             $id=$fetch->id;
    
                
                $created_by=$fetch->created_by;
                $status = $fetch->status;
                $stageNo = $fetch->stage;
                $deptid = getdeptid($con, $created_by);
                $table = "prj_credit_lmt_vndr_approve";
                $fieldname = "prjm_id";
                $getfield = "sts_remark";
                $refid = $id;
                $refcolmn = "status";
                $approver_ary=[];
                $gst_amount= $fetch->gst_amount;
                $employeeid = getapprover($con, $menuid, $stageNo, $status, '', '', $deptid, $gst_amount, $created_by);
                $approver_ary[] = $employeeid;
                $approver_values = explode(',', $approver_ary[0]);


                if (in_array($sessionid, $approver_values)) {
                  $vendor_name= $fetch->vendor_name;
                  $jo_no= $fetch->jo_no;
                  $job_value= $fetch->job_value;
                  $vendor_credit_prcnt= $fetch->vendor_credit_prcnt;
                 
                  $fullname= $fetch->fullname;
                  $created_on= $fetch->created_on;
                  $todt_Expdt= $fetch->todt_Expdt;
                  $id= $fetch->id;

                if ($status == 0) {
                    $data = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, $gst_amount, $created_by, 'prj_credit_lmt_vndr_approve', 'prjm_id', 'approve_by', 'status', 'id', $id, 'stage', '');
                    if ($data == '') {
                            $data = 'Not Available';
                    }
                    $stname = "Raised";
                    $ststyle = "penstyles";
                } else if ($status == 2) {
                    $data = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, $gst_amount, $created_by, 'prj_credit_lmt_vndr_approve', 'prjm_id', 'approve_by', 'status', 'id', $id, 'stage', '');
                    if ($data == '') {
                            $data = 'Not Available';
                    }
                    $stname = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    if ($stname == 'Not Available') {
                            $stname = "Passed-1";
                    }
                    $ststyle = "initialstyle";
                }else if ($status == 4) {
                    $data = statuswithother($con, 'prj_credit_lmt_vndr_approve', 'prjm_id', $id, $status, 'approve_by');
                    if ($data == '') {
                            $data = 'Not Available';
                    }
                    $stname = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    if ($stname == 'Not Available') {
                            $stname = "HOLD";
                    }
                    $ststyle = "initialstyle";
                }
                $SpStatusFun    = getStsandStsdtlsStyle($apv_status);
                $subarrays = array(
                  'i' => $i,
                  'vendor_name' => $vendor_name,
                  'jo_no' => $jo_no,
                  'job_value' => $job_value,
                  'vendor_credit_prcnt' => $vendor_credit_prcnt,
                  'gst_amount' => $gst_amount,
                  'fullname' => $fullname,
                  'created_on' => $created_on,
                  'todt_Expdt' => $todt_Expdt,
                  'stylec' => $ststyle,
                  'stsname' => $stname,
                  'stsdata' => $data,
                  'ststyle' => $SpStatusFun['ststyle'] ?? '',
                  'stsbatch' => $SpStatusFun['stsbatch'] ?? '',
                  'detststyle' => $SpStatusFun['detststyle'] ?? '',
                  'tblid' => $id,
            );
            $mainFarray[] = $subarrays;
      }
      $i++;
      }
      $total_data = count($mainFarray);
      $irrr = 1;
      for ($i = $start; $i < min($start + $limit, $total_data); $i++) {
            $fetchdata = $mainFarray[$i];
                $edit_html = '';
                $output .= '<tr>';
                $output .= '<td class="text-center">' . $irrr . '</td>';
                $output .= '<td>' . $fetchdata['vendor_name']. '</td>';
                $output .= '<td class="text-center">' . $fetchdata['jo_no'] . '</td>';
                $output .= '<td class="text-right"> &#8377 ' .  $fetchdata['job_value'] . '</td>';
                $output .= '<td class="text-center">' . $fetchdata['vendor_credit_prcnt']. ' &#37</td>';
                $output .= '<td class="text-right"> &#8377 ' . $fetchdata['gst_amount'] . '</td>';
                $output .= '<td class="text-center">' . $fetchdata['fullname'] . '</td>';
                $output .= '<td class="text-center">' . $fetchdata['created_on'] . '</td>';
                $output .= '<td class="text-center">' . $fetchdata['todt_Expdt'] . '</td>';
                
                $output .= '<td class="text-center fw-bold vlnSp"><span class="' . $fetchdata['ststyle'] . ' ' . $fetchdata['stsbatch'] . '" style="width:100%">' . $fetchdata['stsname'] . '</span></td>';
                $output .= '<td class="text-center vlnSp ' . $fetchdata['detststyle'] . '">' . $fetchdata['stsdata'] . '</td>';
                
                $output .= '<td style="text-align:center">' . '<a href="vw_limit_req.php?id=' . $fetchdata['tblid'] . '&type=Joborder" style="text-decoration:none;" class="btn btn-success btn-xs mb-0 mr-1"><i class="fa-solid fa-eye"></i>View</a>' . $edit_html . '</td>';
                $output .= '</tr>';

                $irrr++;
      }
      if (count($mainFarray) == '') {
            $output .= '<tr align="center"><td colspan="12"><b style="color:red;">" There is no Pending data available for you  at this time. Please try again later !! "</b></td></tr>';
      }
        
    } else {
        $output .= '<tr align="center"><td colspan="12"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
    }
} 



$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($total_data / $limit);
$sr_flink = '';
$sa_llink = '';
$previous_link = '';
$next_link = '';
$page_link = '';
$range = 2; // Number of pages to show before and after the current page

if ($total_links > ($range * 2)) {
      if ($page < $range + 1) {
            for ($count = 1; $count <= ($range * 2); $count++) {
                  $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
      } else {
            $end_limit = $total_links - $range;
            if ($page > $end_limit) {
                  $page_array[] = 1;
                  $page_array[] = '...';
                  for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
                        $page_array[] = $count;
                  }
            } else {
                  $page_array[] = 1;
                  $page_array[] = '...';
                  for ($count = $page - $range; $count <= $page + $range; $count++) {
                        $page_array[] = $count;
                  }
                  $page_array[] = '...';
                  $page_array[] = $total_links;
            }
      }
} else {
      for ($count = 1; $count <= $total_links; $count++) {
            $page_array[] = $count;
      }
}
for ($count = 0; $count < count($page_array); $count++) {
      if ($page == $page_array[$count]) {
            $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
    </li>
    ';

            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                  $sr_flink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1)">First</a></li>';
                  $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                  $sr_flink = '<li class="page-item disabled"> <a class="page-link" href="#">First</a></li>';
                  $previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
            }
            $next_id = $page_array[$count] + 1;

            if ($next_id >= $total_links) {
                  $next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
                  $sa_llink = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
            } else {
                  $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
                  $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
      } else {
            if ($page_array[$count] == '...') {
                  $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
            } else {
                  $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
                  $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
      }
}
$output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
$output1 .= '</ul>
        </nav>
    </div>
</div>';

$response["tbl"] = $output;
$response["pgHtml"] = $output1;
echo json_encode($response);


//======================================================================================
# Module Name: Finance Module  (LC processing)
# Page Name: LC Entry list . By Sreedhar Panigrahi
# About Page: This page is used for LC entry list php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 12-02-2024
# Modification By: Sreedhar Panigrahi
# Modification Date: 12-02-2024
# Database Tables: 
//======================================================================================
