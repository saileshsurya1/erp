<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Finance Module
# Page Name: Vendor invocie Entry list . By Sreedhar Panigrahi
# About Page: This page is used for vendor invoice entry list php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 19-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Database Tables: 
//======================================================================================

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

$url = "finance/AdjustmentAll/adjustmentEntList.php";
$menuid = getMenuById($con, $url);
$SiteDateFrmt = getdateformat($con);

if ($pageName == 'pending') {
    $statement = mysqli_query($con, $query);
    $total_data = mysqli_num_rows($statement);
    if ($total_data > 0) {
        $i = $start + 1;
        $statement = mysqli_query($con, $query);
        while ($fetchp = mysqli_fetch_object($statement)) {

            $parentTableId = $fetchp->AdjId;
            $empcode = $fetchp->empcode;
            $status = $fetchp->status;
            $stageNo = $fetchp->stageNo;
            $deptid = getdeptid($con, $empcode);

            $approverarray = [];
            $approver = getapprover($con, $menuid, $stageNo, $status, '', '', $deptid, $fetchp->InvAmount, $empcode);
            if (strpos($approver, ',') !== false) {
                $approverarray = array_map('trim', explode(',', $approver));
            } else {
                $approverarray = array(trim($approver));
            }

            if (in_array($sessionid, $approverarray)) {

                $invno = $fetchp->adj_no;
                $organisation = $fetchp->organisation;
                $InvAmount = $fetchp->InvAmount;
                // $entry_date = date('d-m-Y', strtotime($fetchp->entry_date));
                
                $InvDAte = date($SiteDateFrmt, strtotime($fetchp->entry_date));
                $entry_date = date($SiteDateFrmt, strtotime($fetchp->manualdate));
                
                $enterby = $fetchp->enterby;

                if (in_array($status, [0, 2])) {
                    $stsdetails = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, $fetchp->InvAmount, $empcode, 'adjustment_actn_history', 'adj_id', 'createdBy', 'status', 'id', $parentTableId, 'stageNo');
                } else {
                    $stsdetails = statuswithother($con, 'adjustment_actn_history', 'adj_id', $parentTableId, $status, 'createdBy', 'status');
                }
                $stname = getstatus($con, 'adjustment_actn_history', 'adj_id', $parentTableId, 'remark', 'status');
                if ($stname == 'Not Available' && $status == 0) $stname = 'Pending';


                $SpStatusFun  = getStsandStsdtlsStyle($status);
                $ststyle = $SpStatusFun['ststyle'];
                $stsbatch = $SpStatusFun['stsbatch'];
                $detststyle = $SpStatusFun['detststyle'];

                $sPaRy = array(
                    'invno' => $invno,
                    'entry_date' => $entry_date,
                    'InvDAte' => $InvDAte,
                    'organisation' => $organisation,
                    'InvAmount' => $InvAmount,
                    'createdBy' => $enterby,
                    'stname' => $stname,
                    'stsdetails' => $stsdetails,
                    'ststyle' => $ststyle,
                    'stsbatch' => $stsbatch,
                    'detststyle' => $detststyle,
                    'parentTableId' => $parentTableId,
                );
                $AdjApvDataAry[] = $sPaRy;
            }
        }
        $total_data = count($AdjApvDataAry);
        $irrr = ($start + 1);
        for ($i = $start; $i < min($start + $limit, $total_data); $i++) {
            $fetchData = $AdjApvDataAry[$i];

            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center">' . $irrr . '</td>';
            $output .= '<td class="text-center">' . $fetchData['invno'] . '</td>';
            $output .= '<td >' . $fetchData['organisation'] . '</td>';
            $output .= '<td class="text-right">' . $fetchData['InvAmount'] . '</td>';
            $output .= '<td class="text-center ">' . $fetchData['InvDAte'] . '</td>';
            $output .= '<td class="text-center">' . $fetchData['createdBy'] . '</td>';
            $output .= '<td class="text-center ">' . $fetchData['entry_date'] . '</td>';

            $output .= '<td class="text-center fw-bold"><span class="' . $fetchData['ststyle'] . ' ' . $fetchData['stsbatch'] . '" style="width:100%">' . $fetchData['stname'] . '</span></td>';
            $output .= '<td class="text-center ' . $fetchData['detststyle'] . '">' . $fetchData['stsdetails'] . '</td>';
            $output .= '<td class="text-center"><a href="../finance/AdjustmentAll/vw_adjustment_inv.php?id=' . $fetchData['parentTableId'] . '&prv=lst3" class="btn btn-success btn-xs" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i>View</a></td></tr>';
            $irrr++;
        }
        if (count($AdjApvDataAry) == '') {
            $output .= '<tr align="center"><td colspan="10" ><b style="color:red;">" There is no data available at this time. Please try again later !! "</b></td></tr>';
        }
    } else {
        $output .= '<tr align="center"><td colspan="8"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
    }
} else if ($pageName == 'Hold') {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {

            $parentTableId = $fetchp->AdjId;
            $invno = $fetchp->adj_no;
            $organisation = $fetchp->organisation;
            $InvAmount = $fetchp->InvAmount;
            // $entry_date = date('d-m-Y', strtotime($fetchp->entry_date));
            $InvDAte = date($SiteDateFrmt, strtotime($fetchp->entry_date));
            $entry_date = date($SiteDateFrmt, strtotime($fetchp->manualdate));
            $enterby = $fetchp->enterby;
            $empcode = $fetchp->empcode;
            $status = $fetchp->status;
            $stageNo = $fetchp->stageNo;
            $deptid = getdeptid($con, $empcode);

            if (in_array($status, [0, 2])) {
                $stsdetails = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, $fetchp->InvAmount, $empcode, 'adjustment_actn_history', 'adj_id', 'createdBy', 'status', 'id', $parentTableId, 'stageNo');
            } else {
                $stsdetails = statuswithother($con, 'adjustment_actn_history', 'adj_id', $parentTableId, $status, 'createdBy', 'status');
            }
            $stname = getstatus($con, 'adjustment_actn_history', 'adj_id', $parentTableId, 'remark', 'status');
            if ($stname == 'Not Available' && $status == 0) $stname = 'Pending';

            $SpStatusFun  = getStsandStsdtlsStyle($status);
            $ststyle = $SpStatusFun['ststyle'];
            $stsbatch = $SpStatusFun['stsbatch'];
            $detststyle = $SpStatusFun['detststyle'];

            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . $invno . '</td>';
            $output .= '<td >' . $organisation . '</td>';
            $output .= '<td class="text-right">' . $InvAmount . '</td>';
            $output .= '<td class="text-center ">' . $InvDAte . '</td>';
            $output .= '<td>' . $enterby . '</td>';
            $output .= '<td class="text-center ">' . $entry_date . '</td>';


            $output .= '<td class="text-center fw-bold"><span class="' . $ststyle . ' ' . $stsbatch . '" style="width:100%">' . $stname . '</span></td>';
            $output .= '<td class="text-center ' . $detststyle . '">' . $stsdetails . '</td>';

            $output .= '<td class="text-center">';

            $output .= '<a href="../finance/AdjustmentAll/vw_adjustment_inv.php?id=' . $parentTableId . '&prv=lst3" class="btn btn-success btn-xs" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i>View</a>';

            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="8"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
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


$response["tbl"] = $output;
$response["pgHtml"] = $output1;
echo json_encode($response);
