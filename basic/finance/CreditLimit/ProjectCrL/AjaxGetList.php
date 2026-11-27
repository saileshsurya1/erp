<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
//======================================================================================
# Module Name: Finance Module
# Page Name: Project Credit limit Entry List Ajax page 
# About Page: This page is used for Project Credit limit list front view page request listing.
# Creation By: Sreedhar Panigrahi
# Creation Date: 28-06-2024
# Modification By: Sreedhar Panigrahi
# Modification Date: 28-06-2024 
# Linked Page(s): projectCrList.php,projectCrListApv.php
# Database Tables: project_cr_limit, project_cr_limit_history 
//======================================================================================
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];

// Validate and sanitize POST data
$query = isset($_POST['query']) ? $_POST['query'] : '';
$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$pageName = isset($_POST['pageNam']) ? $_POST['pageNam'] : '';
$pageRedirect = isset($_POST['pageRedirect']) ? $_POST['pageRedirect'] : '';

$start = ($page > 1) ? (($page - 1) * $limit) : 0;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit;

// Buffer output
ob_start();

try {
    // Execute the main query
    $statement = mysqli_query($con, $query);
    $total_data = mysqli_num_rows($statement);

    // Execute the filtered query with pagination
    $statement = mysqli_query($con, $filter_query);

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    $output = '';
    $output1 = '';
    $url = "finance/CreditLimit/ProjectCrL/projectCrList.php";
    $menuid = getMenuById($con, $url);

    if ($pageName == 'mypen') {
        if ($total_data > 0) {
            $i = $start + 1;
            $sReeAry = array();
            $statement = mysqli_query($con, $query);
            while ($fetchp = mysqli_fetch_object($statement)) {
                $id = $fetchp->id;


                $prjid = $fetchp->project_id;
                $sprjid = $fetchp->sprjid;
                $credit_amount = $fetchp->credit_amount;
                $status = $fetchp->status;
                $stage_no = $fetchp->stageNo;
                $created_by = $fetchp->created_by;
                $deptid = getdeptid($con, $created_by);


                $approverarray = [];
                $approver = getapprover($con, $menuid, $stage_no, $status, $prjid, $sprjid, $deptid, $credit_amount, $created_by, 'project_cr_limit_history', 'ref_id', $id, 'status', 'stage', 'approve_by', '');
                if (strpos($approver, ',') !== false) {
                    $approverarray = array_map('trim', explode(',', $approver));
                } else {
                    $approverarray = array(trim($approver));
                }


                if (in_array($sessionid, $approverarray)) {

                    $credit_type = $fetchp->credit_type;
                    $req_no = $fetchp->req_no;
                    $Orginal_value = $fetchp->Orginal_value;
                    $credit_prcnt = $fetchp->credit_prcnt;
                    $form_date = date('d-m-Y', strtotime($fetchp->form_date));
                    $exp_date = date('d-m-Y', strtotime($fetchp->exp_date));
                    $created_dt = date('d-m-Y', strtotime($fetchp->created_dt));
                    $fullname = $fetchp->fullname;
                    $pname = $fetchp->pname;

                    $dtlstable = "project_cr_limit_history";
                    $dtlsrefidcol = "ref_id";
                    $dtlsapprovercol = "approve_by";
                    $dtlsstatuscol = "status";
                    $tblid = $id;
                    $refid = 'id';

                    if ($status == 0 || $status == 2) {

                        $data = payliststatuswith($con, $menuid, $stage_no, $status, $prjid, $sprjid, $deptid, $credit_amount, $created_by, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $refid, 'stage');
                    } else {
                        $data = statuswithother($con, 'project_cr_limit_history', 'ref_id', $id, $status, 'approve_by', 'status');
                    }

                    $stname = getstatus($con, 'project_cr_limit_history', 'ref_id', $id, 'remark', 'status');
                    if ($stname == 'Not Available') {
                        $stname = 'Raised';
                    }

                    $SpStatusFun = getStsandStsdtlsStyle($status);
                    $ststyle = $SpStatusFun['ststyle'];
                    $stsbatch = $SpStatusFun['stsbatch'];
                    $detststyle = $SpStatusFun['detststyle'];



                    $sPaRy = array(
                        'i' => $i,
                        'id' => $id,
                        'pname' => $pname,
                        'Orginal_value' => $Orginal_value,
                        'credit_prcnt' => $credit_prcnt,
                        'credit_amount' => $credit_amount,
                        'form_date' => $form_date,
                        'exp_date' => $exp_date,
                        'fullname' => $fullname,
                        'created_dt' => $created_dt,
                        'ststyle' => $ststyle,
                        'stsbatch' => $stsbatch,
                        'detststyle' => $detststyle,
                        'data' => $data,
                        'stname' => $stname,
                    );
                    $sReeAry[] = $sPaRy;
                }
                $i++;
            }
            $total_data = count($sReeAry);
            $irrr = ($start + 1);
            for ($i = $start; $i < min($start + $limit, $total_data); $i++) {
                $SrE = $sReeAry[$i];

                $output .= '<tr>';
                $output .= '<td class="text-center">' . $irrr . '</td>';
                $output .= '<td class="text-left">' . $SrE['pname'] . '</td>';
                $output .= '<td class="text-right">&#8377; ' . $SrE['Orginal_value'] . '</td>';
                $output .= '<td class="text-center">' . $SrE['credit_prcnt'] . ' &#37;</td>';
                $output .= '<td class="text-right fw-bold" style="color:darkblue;">&#8377; ' . $SrE['credit_amount'] . '</td>';
                $output .= '<td class="text-center" style="color:cornflowerblue;">' . $SrE['form_date'] . '</td>';
                $output .= '<td class="text-center"style="color:darkred;">' . $SrE['exp_date'] . '</td>';
                $output .= '<td class="text-center">' . $SrE['fullname'] . '</td>';
                $output .= '<td class="text-center">' . $SrE['created_dt'] . '</td>';
                $output .= '<td class="text-center fw-bold"><span class="' . $SrE['stsbatch'] . ' ' . $SrE['ststyle'] . '" style="width:100%">'  . $SrE['stname'] . '</span> </td>';
                $output .= '<td class="text-left ' . $SrE['detststyle'] . '">' . $SrE['data'] . '</td>';
                $output .= '<td class="text-center">';
                $output .= '<a href="ProjectCrLimitView.php?id=' . $SrE['id'] . '&prv=' . urlencode($pageRedirect) . '" class="btn btn-success btn-xs mb-1 " onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i>View</a>';
                $output .= '</td>';
                $output .= '</tr>';
                $irrr++;
            }
            if (count($sReeAry) == '') {
                $output .= '<tr align="center"><td colspan="13" ><b style="color:red;">" There is no data available at this time. Please try again later !! "</b></td></tr>';
            }
        } else {
            $output .= '<tr align="center"><td colspan="13" ><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
        }
    } else {
        if ($total_data > 0) {
            $i = $start + 1;
            // santosh new modification
            if ($pageRedirect == 'lst1') {
                $maxStage = getmaxStage($con, "project_cr_limit_history", "stage");
            }
            // end santosh
            while ($fetchp = mysqli_fetch_object($statement)) {
                $id = $fetchp->id;
                $credit_type = $fetchp->credit_type;
                $req_no = $fetchp->req_no;
                $project_id = $fetchp->project_id;
                $sprjid = $fetchp->sprjid;
                $Orginal_value = $fetchp->Orginal_value;
                $credit_prcnt = $fetchp->credit_prcnt;
                $credit_amount = $fetchp->credit_amount;
                $form_date = date('d-m-Y', strtotime($fetchp->form_date));
                $exp_date = date('d-m-Y', strtotime($fetchp->exp_date));
                $status = $fetchp->status;
                $stage_no = $fetchp->stageNo;
                $created_by = $fetchp->created_by;
                $created_dt = date('d-m-Y', strtotime($fetchp->created_dt));
                $fullname = $fetchp->fullname;
                $pname = $fetchp->pname;

                $deptid = getdeptid($con, $created_by);
                $dtlstable = "project_cr_limit_history";
                $dtlsrefidcol = "ref_id";
                $dtlsapprovercol = "approve_by";
                $dtlsstatuscol = "status";
                $tblid = $id;
                $refid = 'id';

                if ($status == 0 || $status == 2) {
                    $data = payliststatuswith($con, $menuid, $stage_no, $status, $project_id, $sprjid, $deptid, $credit_amount, $created_by, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $refid, 'stage');
                } else {
                    $data = statuswithother($con, 'project_cr_limit_history', 'ref_id', $id, $status, 'approve_by', 'status');
                }
                $stname = getstatus($con, 'project_cr_limit_history', 'ref_id', $id, 'remark', 'status');
                if ($stname == 'Not Available') {
                    $stname = 'Raised';
                }

                // santosh new modification
                if ($pageRedirect == 'lst1') {
                    $approver_array = getApprover_delay($con, $dtlstable, $dtlsrefidcol, $dtlsstatuscol, 'stage', $dtlsapprovercol, 'approve_date', $tblid);
                }
                // end 

                $SpStatusFun = getStsandStsdtlsStyle($status);
                $ststyle = $SpStatusFun['ststyle'];
                $stsbatch = $SpStatusFun['stsbatch'];
                $detststyle = $SpStatusFun['detststyle'];

                $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td class="text-left">' . $pname . '</td>';
                $output .= '<td class="text-right">&#8377; ' . $Orginal_value . '</td>';
                $output .= '<td class="text-center">' . $credit_prcnt . ' &#37;</td>';
                $output .= '<td class="text-right fw-bold" style="color:darkblue;">&#8377; ' . $credit_amount . '</td>';
                $output .= '<td class="text-center" style="color:cornflowerblue;">' . $form_date . '</td>';
                $output .= '<td class="text-center"style="color:darkred;">' . $exp_date . '</td>';
                $output .= '<td class="text-center">' . $fullname . '</td>';
                $output .= '<td class="text-center">' . $created_dt . '</td>';
                $output .= '<td class="text-center fw-bold"><span class="' . $stsbatch . ' ' . $ststyle . '" style="width:100%">' . $stname . '</span> </td>';
                $output .= '<td class="text-left ' . $detststyle . '">' . $data . '</td>';
                // santosh
                if ($pageRedirect == 'lst1') {
                    $output .= getApprover_delay_dynamic_td($approver_array, $maxStage);
                }
                // end
                $output .= '<td class="text-center p-0" >';
                $output .= '<a href="ProjectCrLimitView.php?id=' . $id . '&prv=' . urlencode($pageRedirect) . '" class="btn btn-success btn-xs  ml-0 mr-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> View</a>';
                if ($sessionid == $created_by && ($status == 0 || $status == 3)) {
                    $output .= '<a href="edit_project_cr_limit.php?id=' . $id . '&prv=' . urlencode($pageRedirect) . '" class="btn btn-warning btn-xs  mr-0" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> Edit</a>';
                }
                $output .= '</td>';
                $output .= '</tr>';
                $i++;
            }
        } else {
            $output .= '<tr align="center"><td colspan="14"><b style="color:red;">" No data was found. Please try your request again! Please check it again "</b></td></tr>';
        }
    }


    $end = $limit * $page;
    $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

    $output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination m-0">';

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

    $response = ["tbl" => $output, "pgHtml" => $output1];

    // Clear the output buffer
    ob_end_clean();
    echo json_encode($response);
} catch (Exception $e) {
    ob_end_clean();
    $response = ["error" => $e->getMessage()];
    echo json_encode($response);
}
