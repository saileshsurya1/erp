<?php
require_once('../config.php');
include('../approvalmatrixfunction.php');
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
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

if ($pageName == "PendingInternalFundTransfer") {
    if ($tabName == 'all') {
        if ($total_data > 0) {
            $url = "finance/payapproval_internal_fund_transfer.php";
            $menuid = getMenuById($con, $url);
            $i = $start + 1;
            $mArray = [];
            $statement = mysqli_query($con, $query);
            if (!$statement) {
                die("Error executing query: " . mysqli_error($con));
            }
            while ($fetch = mysqli_fetch_object($statement)) {
                $stage_no = $fetch->current_aprvl_stage; //stage no 
                $stat = $fetch->approval_status;
                $request_amount = $fetch->transfer_amt;
                $gettable = 'internal_fund_aprvl_msg';
                $colfield1 = 'request_id';
                $colfield2 = 'stat_msg_by';
                $colfield3 = 'req_status';
                $stageColumnHistory = 'reqaprvstg';
                $created_by = $fetch->created_by;
                $dept_id = getdeptid($con, $created_by);
                $project_id = $fetch->from_project_id;
                $subproj_id = $fetch->from_sub_project_id;
                $refid = $fetch->id;
                $org_id = $fetch->from_org_id;
                $approvar = checkbutton($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refid, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id);
                $approverIds = explode(',', $approvar);
                $sessionid = $_SESSION['ERP_SESS_ID'];

                if (in_array($sessionid, $approverIds)) {
                    $from_project = !empty($fetch->from_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->from_project_id) : 'Not Available';
                    $to_project = !empty($fetch->to_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->to_project_id) : 'Not Available';
                    $from_subproject = !empty($fetch->from_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->from_sub_project_id) : 'Not Available';
                    $to_subproject = !empty($fetch->to_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->to_sub_project_id) : 'Not Available';
                    $from_organ_name = !empty($fetch->from_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->from_org_id) : 'Not Available';
                    $to_organ_name = !empty($fetch->to_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->to_org_id) : 'Not Available';
                    $from_bnk_acc = !empty($fetch->from_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->from_acc_name_id) : 'Not Available';
                    $to_bnk_acc = !empty($fetch->to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->to_acc_name_id) : 'Not Available';
                    $responsible_person = !empty($fetch->respose_person) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->respose_person) : 'Not Available';
                    $created_by = !empty($fetch->created_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->created_by) : 'Not Available';
                    $empid = $fetch->created_by;
                    $dt = $fetch->created_at;
                    $datefomat = getdateformat($con); //D-M-Y
                    $req_dts = date($datefomat, strtotime($dt));
                    $stat = $fetch->approval_status;
                    if ($stat == 0) {
                        $approval_status = "<span style='font-weight: bold; color: #0ebaa2;'>Not Reviewed</span>";
                    } else if ($stat == 1) {
                        $approval_status = "<span style='font-weight: bold; color: green;'>Approved</span>";
                    } else {
                        $approval_status = "<span style='font-weight: bold; color: red;'>Rejected</span>";
                    }
                    if ($stat == '0') {
                        $status = 'Request Raised';
                        $color = 'color: Orange';
                    } elseif ($stat != '1') {
                        $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                        $color = 'color: Red';
                        $status = $status;
                    } elseif ($stat == '1') {
                        $status = 'Approved';
                        $color = 'color: green';
                    }
                    $deptid = getdeptid($con, $empid);
                    $stage_no = $fetch->current_aprvl_stage;
                    $prjid = $fetch->from_project_id;
                    $sprjid = $fetch->from_sub_project_id;
                    $request_amount = $fetch->transfer_amt;
                    $dtlstable = "internal_fund_aprvl_msg"; // history table name
                    $dtlsrefidcol = "request_id"; // history table foreign key
                    $getfield_id = "stat_msg_by"; // history table approval id store feild
                    $dtlsstatuscol = "req_status"; // history table approval status
                    $tblid = "id"; // primary key of main table
                    $refid = $fetch->id;
                    $stageColumnHistory = "reqaprvstg";
                    $org_id = $fetch->from_org_id;
                    if ($stat == 0 || $stat == 2) {
                        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                    } else {
                        $data = statuswithother($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
                    }
                    $sPaRy = [
                        'sl' => $i,
                        'id' => $fetch->id,
                        'request_number' => $fetch->request_num,
                        'from_project' => $from_project,
                        'to_project' => $to_project,
                        'from_subproject' => $from_subproject,
                        'to_subproject' => $to_subproject,
                        'from_organ_name' => $from_organ_name,
                        'to_organ_name' => $to_organ_name,
                        'from_bnk_acc' => $from_bnk_acc,
                        'to_bnk_acc' => $to_bnk_acc,
                        'requested_amt' => $request_amount,
                        'responsible_person' => $responsible_person,
                        'created_by' => $created_by,
                        'created_date' => $req_dts,
                        'status' => $status,
                        'color' => $color, 
                        'status_details' => $data
                    ];
                    // var_dump($sPaRy);
                    // exit;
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
                $output .= '<td class="text-center">' . $sArray['request_number'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['from_project'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['from_subproject'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['from_organ_name'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['from_bnk_acc'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['to_project'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['to_subproject'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['to_organ_name'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['to_bnk_acc'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['requested_amt'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['responsible_person'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['created_by'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['created_date'] . '</td>';
                $output .= '<td class="text-center"><span style="' . $sArray['color'] . '">' . $sArray['status'] . '</span></td>';
                $output .= '<td class="text-center">' . $sArray['status_details'] . '</td>';
                $output .= '<td class="text-center">
                     <a href="' . SITE_URL . '/basic/finance/payment/inbnk_fund_transefer/view.php?id=' . $sArray['id'] . '"  style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                   </td></tr>';
                $l++;
            }
            if ($total_data == 0) {
                $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"There is no data available at this time. Please try again later!!"</b></td></tr>';
            }
        } else {
            $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"No data was found. Please try your request again!"</b></td></tr>';
        }
    } else if ($tabName == 'hld') {
        if ($total_data > 0) {
            $url = 'finance/payapproval_internal_fund_transfer.php';
            $menuid = getMenuById($con, $url);
            $i = $start + 1;
            $statement = mysqli_query($con, $filter_query);
            if (!$statement) {
                die("Error executing query: " . mysqli_error($con));
            }
            while ($fetch = mysqli_fetch_object($statement)) {
                $approverarray = [];
                $stage_no = $fetch->current_aprvl_stage;
                $stat = $fetch->approval_status;
                $empid = $fetch->created_by;
                $deptid = getdeptid($con, $empid);
                $prjid = $fetch->from_project_id;
                $sprjid = $fetch->from_sub_project_id;
                $request_amount = $fetch->transfer_amt;
                $dtlstable = "internal_fund_aprvl_msg"; // history table name
                $dtlsrefidcol = "request_id"; // history table foreign key
                $getfield_id = "stat_msg_by"; // history table approval id store feild
                $dtlsstatuscol = "req_status"; // history table approval status
                $tblid = "id"; // primary key of main table
                $refid = $fetch->id;
                $stageColumnHistory = "reqaprvstg";
                $from_project = !empty($fetch->from_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->from_project_id) : 'Not Available';
                $to_project = !empty($fetch->to_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->to_project_id) : 'Not Available';
                $from_subproject = !empty($fetch->from_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->from_sub_project_id) : 'Not Available';
                $to_subproject = !empty($fetch->to_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->to_sub_project_id) : 'Not Available';
                $from_organ_name = !empty($fetch->from_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->from_org_id) : 'Not Available';
                $to_organ_name = !empty($fetch->to_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->to_org_id) : 'Not Available';
                $from_bnk_acc = !empty($fetch->from_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->from_acc_name_id) : 'Not Available';
                $to_bnk_acc = !empty($fetch->to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->to_acc_name_id) : 'Not Available';
                $responsible_person = !empty($fetch->respose_person) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->respose_person) : 'Not Available';
                $created_by = !empty($empid) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $empid) : 'Not Available';
                $dt = $fetch->created_at;
                $datefomat = getdateformat($con); //D-M-Y
                $req_dts = date($datefomat, strtotime($dt));
                $SpStatusFun = getStsandStsdtlsStyle($stat);
                $org_id = $fetch->orgnstn_id;
                if ($stat == '0') {
                    $status = 'Request Raised';
                    $color = 'color: Orange';
                } elseif ($stat == '6') {
                    $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                    $color = 'color: Red';
                    $status = $status;
                } elseif ($stat != '1') {
                    $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                    $color = 'color: purple';
                    $status = $status;
                } elseif ($stat == '1') {
                    $status = 'Approved';
                    $color = 'color: green';
                }
                if ($stat == 0 || $stat == 2) {
                    $statusdetail =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                } else {
                    $statusdetail = statuswithother($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
                }
                $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td>' . $fetch->request_num . '</td>';
                $output .= '<td class="text-center wrap-text">' . $from_project . '</td>
                   <td class="text-center wrap-text">' . $from_subproject . '</td>
                   <td class="text-center">' . $from_organ_name . '</td>
                   <td class="text-center">' . $from_bnk_acc . '</td>
                   <td class="text-center">' . $to_project . '</td>
                   <td class="text-center">' . $to_subproject . '</td>
                   <td class="text-center">' . $to_organ_name . '</td>
                   <td class="text-center">' . $to_bnk_acc . '</td>
                   <td class="text-center">' . $fetch->transfer_amt . '</td>
                   <td class="text-center">' . $responsible_person . '</td>
                   <td class="text-center">' . $created_by . '</td>
                   <td class="text-center">' . $req_dts . '</td>
                   <td class="text-center"><span style="' . $color . ';font-weight:600;">' . $status . '</span></td>
                   <td class="text-center">' . $statusdetail . '</td>';
                $output .= '<td  style="vertical-align: middle;padding-left:5px;padding-right:0px">';
                $output .= '<a href="' . SITE_URL . '/basic/finance/payment/inbnk_fund_transefer/view.php?id=' . $fetch->id . '"  style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
                $output .= '</td>
                </tr>';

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
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
$output1 .= '
   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
   <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
      <div class="pagination-container">
         <nav>
            <ul class="pagination">';
$total_links = ceil($total_data / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';
if ($total_links > 4) {
    if ($page < 5) {
        for ($count = 1; $count <= 5; $count++) {
            $page_array[] = $count;
        }
        $page_array[] = '...';
        $page_array[] = $total_links;
    } else {
        $end_limit = $total_links - 5;
        if ($page > $end_limit) {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $end_limit; $count <= $total_links; $count++) {
                $page_array[] = $count;
            }
        } else {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $page - 1; $count <= $page + 1; $count++) {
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
            $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
        } else {
            $previous_link = '
            <li class="page-item disabled">
               <a class="page-link" href="#">Previous</a>
            </li>
            ';
        }
        $next_id = $page_array[$count] + 1;
        if ($next_id >= $total_links) {
            $next_link = '
            <li class="page-item disabled">
               <a class="page-link" href="#">Next</a>
            </li>
               ';
        } else {
            $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
        }
    } else {
        if ($page_array[$count] == '...') {
            $page_link .= '
            <li class="page-item disabled">
               <a class="page-link" href="#">...</a>
            </li>
            ';
        } else {
            $page_link .= '
            <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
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
if ($pageName == "") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
