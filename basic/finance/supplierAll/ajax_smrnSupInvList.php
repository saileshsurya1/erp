<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
require_once('../dbFun.php');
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
$db = new Dbfun($con);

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
$url = "finance/supplierAll/Short_supply_supplier_entrylist.php";
$menuid = getMenuById($con, $url);
$SiteDateFrmt = getdateformat($con);

if ($pageName == 'Alldata') {
    $di = "i have enter in alldata";
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {

            $parentTableId = $fetchp->id;
            $smrnId = $fetchp->smrn_id;
            $created_by = $fetchp->created_by;
            $created_on = $fetchp->created_dt;
            $invc_dte = $fetchp->challan_dt;
            $dispatch_date = $fetchp->smrn_dt;
            $suplr_inv_id = $fetchp->suplr_inv_id; // parent mrn SupInvoice (fin_inv_proc_supplier)
            $parentMRNid = $db->shownamefromidAlt('mrnid', 'fin_inv_proc_supplier', "id='$suplr_inv_id'");
            $suplr_name_id = $fetchp->suplr_id;
            $inv_no = $fetchp->invNo;
            $stageNo = $fetchp->stageNo;
            $status = $fetchp->status;
            $deptid = getdeptid($con, $created_by);

            $org_name_id = $fetchp->org_id;
            $prj_id = $fetchp->prj_id;
            $sprj_id = $fetchp->sprj_id;
            
            $po_no = $fetchp->po_no;

            $orgName = $fetchp->organisation;
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            $supplier_name = $fetchp->supplier_name;
            $created_byNm = $fetchp->fullname;

            $created_on = date('d-m-Y H:i:s', strtotime($fetchp->created_dt));
            $dispatch_date = date($SiteDateFrmt, strtotime($dispatch_date));
            $invc_dte = date($SiteDateFrmt, strtotime($invc_dte));

            if ($status == 0 || $status == 2) {
                $stsdetails = payliststatuswith($con, $menuid, $stageNo, $status, $prj_id, $sprj_id, $deptid, '', $created_by, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', 'created_by', 'status', 'id', $parentTableId, 'stageNo',$org_name_id);
            } else {
                $stsdetails = statuswithother($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, $status, 'created_by', 'status');
            }
            $stname = getstatus($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, 'remark', 'status');
            if ($stname == 'Not Available' && $status == 0) $stname = 'Pending';

            $SpStatusFun  = getStsandStsdtlsStyle($status);
            $ststyle = $SpStatusFun['ststyle'];
            $stsbatch = $SpStatusFun['stsbatch'];
            $detststyle = $SpStatusFun['detststyle'];

            // Generate table row
            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center vlnSp">' . $i . '</td>';
            // $output .= '<td class="text-center vlnSp">' . $smrnId . '</td>'; // not needed this in only for the testing purpose i have placed hear this 
            $output .= '<td class="text-center vlnSp">' . $inv_no . '</td>';
            $output .= '<td class="text-center vlnSp">' . $po_no . '</td>';
            $output .= '<td class="text-center vlnSp">' . $invc_dte . '</td>';
            $output .= '<td class="text-center vlnSp">' . $dispatch_date . '</td>';
            $output .= '<td class="text-center vlnSp">' . $supplier_name . '</td>';
            $output .= '<td class="text-center vlnSp">' . $orgName . '</td>';
            $output .= '<td class="text-center vlnSp">' . $pname . '</td>';
            $output .= '<td class="text-center vlnSp">' . $spname . '</td>';
            $output .= '<td class="text-center vlnSp">' . $created_byNm . '</td>';
            $output .= '<td class="text-center vlnSp">' . $created_on . '</td>';
            $output .= '<td class="text-center fw-bold"><span class="' . $ststyle . ' ' . $stsbatch . '" style="width:100%">' . $stname . '</span></td>';
            $output .= '<td class="text-center ' . $detststyle . '">' . $stsdetails . '</td>';
            $output .= '<td class="text-center vlnSp">';
            $output .= '<a href="supplier_InvView_shmrn.php?smrn=' . $smrnId . '&parentMRN=' . $parentMRNid . '&prv=lst1" class="btn btn-danger btn-xs" onclick="storeCurrentPageURL()"><i class="fa-solid fa-receipt"></i> View </a>';
            $output .= '</td>';
            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="12"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
    }
} else if ($pageName == 'shrmns') {
    $di = "i have enter in shmrn";
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {

            $smrnId = $fetchp->smrnId;
            $created_by = $fetchp->created_by;
            $created_on = $fetchp->created_on;
            $dispatch_date = $fetchp->dispatch_date;
            $parentMRNid = $fetchp->parentMRNid;
            $ChildSupAssign = $fetchp->ChildSupAssign;
            $suplr_name_id = $fetchp->suplr_name_id;
            $inv_no = $fetchp->inv_no;
            $ParentSupAssign = $fetchp->ParentSupAssign;
            $invc_dte = $fetchp->invc_dte;

            $org_name_id = $fetchp->org_name_id;
            $prj_id = $fetchp->prj_id;
            $sp_id = $fetchp->sp_id;
            
            $po_no = $fetchp->po_no;

            $orgName = $fetchp->orgName;
            $pname = $fetchp->projectName;
            $spname = $fetchp->subProjectName;
            $created_byNm = $fetchp->createdByName;

            $created_on = date($SiteDateFrmt, strtotime($fetchp->created_on));
            $dispatch_date = date($SiteDateFrmt, strtotime($fetchp->dispatch_date));
            $invc_dte = date($SiteDateFrmt, strtotime($fetchp->invc_dte));


            // Generate table row
            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center vlnSp">' . $i . '</td>';
            // $output .= '<td class="text-center vlnSp">' . $smrnId . '</td>'; //not needed this in only for the testing purpose i have placed hear this 
            $output .= '<td class="text-center vlnSp">' . $inv_no . '</td>';
            $output .= '<td class="text-center vlnSp">' . $po_no . '</td>';
            $output .= '<td class="text-center vlnSp">' . $invc_dte . '</td>';
            $output .= '<td class="text-center vlnSp">' . $dispatch_date . '</td>';
            $output .= '<td class="text-center vlnSp">' . $fetchp->supplier_name . '</td>';
            $output .= '<td class="text-center vlnSp">' . $orgName . '</td>';
            $output .= '<td class="text-center vlnSp">' . $pname . '</td>';
            $output .= '<td class="text-center vlnSp">' . $spname . '</td>';
            $output .= '<td class="text-center vlnSp">' . $created_byNm . '</td>';
            $output .= '<td class="text-center vlnSp">' . $created_on . '</td>';
            $output .= '<td class="text-center vlnSp"> Not Generated </td>';
            $output .= '<td class="text-center vlnSp"> -- </td>';
            $output .= '<td class="text-center vlnSp">';
            $output .= '<a href="supplier_InvGenrate_shmrn.php?smrn=' . $smrnId . '&parentMRN=' . $parentMRNid . '&prv=lst1" class="btn btn-danger btn-xs" onclick="storeCurrentPageURL()"><i class="fa-solid fa-receipt"></i> Generate </a>';
            $output .= '</td>';
            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="12"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
    }
} else if ($pageName == 'appvpending') {
    $di = "i have enter in appvpending";
    $statement = mysqli_query($con, $query);
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {

            $parentTableId = $fetchp->id;
            $smrnId = $fetchp->smrn_id;
            $created_by = $fetchp->created_by;
            $created_on = $fetchp->created_dt;
            $invc_dte = $fetchp->challan_dt;
            $dispatch_date = $fetchp->smrn_dt;
            $suplr_inv_id = $fetchp->suplr_inv_id; // parent mrn SupInvoice (fin_inv_proc_supplier)
            $parentMRNid = $db->shownamefromidAlt('mrnid', 'fin_inv_proc_supplier', "id='$suplr_inv_id'");
            $suplr_name_id = $fetchp->suplr_id;
            $inv_no = $fetchp->invNo;
            $PO_no = $fetchp->po_no;
            $stageNo = $fetchp->stageNo;
            $status = $fetchp->status;
            $deptid = getdeptid($con, $created_by);

            $org_name_id = $fetchp->org_id;
            $prj_id = $fetchp->prj_id;
            $sprj_id = $fetchp->sprj_id;

            $orgName = $fetchp->organisation;
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            $supplier_name = $fetchp->supplier_name;
            $created_byNm = $fetchp->fullname;

            $gettable = 'fin_inv_proc_supplier_history_shmrn';
            $colfield1 = 'shmrn_inv_id';
            $colfield2 = 'created_by';
            $colfield3 = 'status';
            $stageColumnHistory = 'stageNo';

            $action_button_show = checkbutton($con, $menuid, $stageNo, $status, $prj_id, $sprj_id, $deptid, '', $gettable, $colfield1, $parentTableId, $colfield2, $colfield3, $created_by, $stageColumnHistory,$org_name_id);

            $empdtls = explode(',', $action_button_show);

            if (in_array($sessionid, $empdtls)) {
                $created_on = date('d-m-Y H:i:s', strtotime($fetchp->created_dt));
                $dispatch_date = date($SiteDateFrmt, strtotime($dispatch_date));
                $invc_dte = date($SiteDateFrmt, strtotime($invc_dte));

                if ($status == 0 || $status == 2) {
                    $stsdetails = payliststatuswith($con, $menuid, $stageNo, $status, $prj_id, $sprj_id, $deptid, '', $created_by, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', 'created_by', 'status', 'id', $parentTableId, 'stageNo',$org_name_id);
                } else {
                    $stsdetails = statuswithother($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, $status, 'created_by', 'status');
                }
                $stname = getstatus($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, 'remark', 'status');
                if ($stname == 'Not Available' && $status == 0) $stname = 'Pending';

                $SpStatusFun  = getStsandStsdtlsStyle($status);
                $ststyle = $SpStatusFun['ststyle'];
                $stsbatch = $SpStatusFun['stsbatch'];
                $detststyle = $SpStatusFun['detststyle'];

                $sPaRy = [
                    'sl' => $i,
                    'smrnId' => $smrnId,
                    'inv_no' => $inv_no,
                    'PO_no' => $PO_no,
                    'invc_dte' => $invc_dte,
                    'dispatch_date' => $dispatch_date,
                    'supplier_name' => $supplier_name,
                    'orgName' => $orgName,
                    'pname' => $pname,
                    'spname' => $spname,
                    'created_byNm' => $created_byNm,
                    'created_on' => $created_on,
                    'parentMRNid' => $parentMRNid,
                    'ststyle' => $SpStatusFun['ststyle'],
                    'stsbatch' => $SpStatusFun['stsbatch'],
                    'detststyle' => $SpStatusFun['detststyle'],
                    'stname' => $stname,
                    'stsdetails' => $stsdetails,

                ];
                $mArray[] = $sPaRy;
                $i++;
            }
        }
        $total_data = count($mArray);
        $l = $start + 1;
        for ($i = $start; $i < min($start + $limit, $total_data); $i++) {

            $sArray = $mArray[$i];
            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center vlnSp">' . $l . '</td>';
            // $output .= '<td class="text-center vlnSp">' . $sArray['smrnId'] . '</td>'; //not needed this in only for the testing purpose i have placed hear this 
            $output .= '<td class="text-center vlnSp">' . $sArray['inv_no'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['PO_no'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['invc_dte'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['dispatch_date'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['supplier_name'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['orgName'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['pname'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['spname'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['created_byNm'] . '</td>';
            $output .= '<td class="text-center vlnSp">' . $sArray['created_on'] . '</td>';
            $output .= '<td class="text-center fw-bold"><span class="' . $sArray['stsbatch'] . ' ' . $sArray['ststyle'] . '" style="width:100%">' . $sArray['stname'] . '</span></td>';
            $output .= '<td class="text-center ' . $sArray['detststyle'] . '">' . $sArray['stsdetails'] . '</td>';
            $output .= '<td class="text-center vlnSp">';
            $output .= '<a href="supplier_InvView_shmrn.php?smrn=' . $sArray['smrnId'] . '&parentMRN=' . $sArray['parentMRNid'] . '&prv=lst1" class="btn btn-danger btn-xs" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> View </a>';
            $output .= '</td>';
            $output .= '</tr>';

            $l++;
        }

        if ($total_data == 0) {
            $output .= '<tr align="center"><td colspan="12"><b style="color:red;">"There is no data available at this time. Please try again later!!"</b></td></tr>';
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
$response["text"] = $di;

echo json_encode($response);
