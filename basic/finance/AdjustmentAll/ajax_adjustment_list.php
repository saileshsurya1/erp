<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('../dbFunctions.php');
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
$db = new Dbfunctions($con);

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

if ($pageName == 'Approverpending') {
    if ($total_data > 0) {
        $i = $start + 1;
        $statement = mysqli_query($con, $query);
        while ($fetchp = mysqli_fetch_object($statement)) {

            $parentTableId = $fetchp->AdjId;
            $empcode = $fetchp->empcode;
            $status = $fetchp->status;
            $stageNo = $fetchp->stageNo;
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            if(empty($pname)) $pname = '<p class="text-danger">Not Available</p>';
            if(empty($spname)) $spname = '<p class="text-danger">Not Available</p>';
            $deptid = getdeptid($con, $empcode);

            $approverarray = [];
            $name = '';
            $col_nms = '';
            $drList = [];
            $crList = [];

            $approver = getapprover($con, $menuid, $stageNo, $status, '', '', $deptid, $fetchp->InvAmount, $empcode);
            if (strpos($approver, ',') !== false) {
                $approverarray = array_map('trim', explode(',', $approver));
            } else {
                $approverarray = array(trim($approver));
            }

            if (in_array($sessionid, $approverarray)) {

                $invno = $fetchp->adj_no;
                $organisation = $fetchp->organisation;
                $InvAmount = $db->formatIndianCurrencySP($fetchp->InvAmount, '1');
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
                $drList = [];
                $crList = [];

                $result = mysqli_query($con, "SELECT * FROM adjustment_entry_details WHERE adj_id='$parentTableId'");
                while ($fetchp = mysqli_fetch_object($result)) {
                    $dc_typ = $fetchp->dc_typ;  // Debit or Credit 
                    $inv_typ = $fetchp->inv_typ;  // Particular or Category
                    $nm = $fetchp->nm;  // Head type or name
                    $dbt = $fetchp->dbt;  // Debit amount
                    $crdt = $fetchp->crdt;  // Credit amount


                    $getbmsqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype`  WHERE id='$inv_typ' AND `status`='1'");
                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                        $id = $fthbms->id;
                        $subtypenm = $fthbms->subtypenm;
                        $lnkwith = $fthbms->lnkwith;
                        $col_nm = $fthbms->col_nm;
                    }
                    if ($col_nm != '') {
                        $qury = mysqli_query($con, "SELECT id,$col_nm FROM $lnkwith WHERE id='$nm'");
                        while ($row = mysqli_fetch_object($qury)) {
                            $col_nms = $row->$col_nm;
                        }
                    } else $col_nms = "NA";

                    $trans_for1 = $fetchp->trans_for;
                    if ($inv_typ == 12 && $trans_for1 == 2) {
                        $trans_for = 'RESCO';
                        $prj = $fetchp->prj;
                        $subprj = $fetchp->subprj;
                        $unit = $fetchp->unit;
                        /* get project name*/
                        $get_prj = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE id='$prj' ");
                        $fthprj = mysqli_fetch_object($get_prj);
                        $project_name = $fthprj->pname;
                        /* get sub project name*/
                        $get_subprj = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE id='$subprj' ");
                        $fth_subprj = mysqli_fetch_object($get_subprj);
                        $sub_prjname = $fth_subprj->spname;
                        /* get unit name*/
                        $get_untdtls = mysqli_query($con, "SELECT `id`, `unitname` FROM `resco_unitbill` WHERE `id`='$unit'");
                        $ftch_untdtls = mysqli_fetch_object($get_untdtls);
                        $unit_name = $ftch_untdtls->unitname;
                        $name = "<b>". $col_nms . " (Client),  </b>" . $trans_for . " (Type)," . $project_name . " (Project), " . $sub_prjname . " (Subproject), " . $unit_name . " (Unit)";
                    } else if ($inv_typ == 12 && $trans_for1 == 1) {
                        $trans_for = 'EPC';
                        $name = "<b>".  $col_nms . " (Client), </b>" . $trans_for . " (Type)";
                    } else $name = "<b>" . $col_nms . "</b>";



                    // Categorize into Credit or Debit columns
                    if ($dc_typ == '1') {
                        $drList[] = "{$subtypenm} -> " . " {$name}  ( " . $db->formatIndianCurrencySP($dbt, '1') . " )";
                    } elseif ($dc_typ == '2') {
                        $crList[] = "{$subtypenm} -> " . "{$name} ( " . $db->formatIndianCurrencySP($crdt, '1') . " )";
                    }
                }

                $sPaRy = array(
                    'invno' => $invno,
                    'entry_date' => $entry_date,
                    'InvDAte' => $InvDAte,
                    'organisation' => $organisation,
                    'drList' => $drList,
                    'crList' => $crList,
                    'InvAmount' => $InvAmount,
                    'createdBy' => $enterby,
                    'pname' => $pname,
                    'spname' => $spname,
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
            $drListSub = [];
            $crListSub = [];
            $drListSub = $fetchData['drList'];
            $crListSub = $fetchData['crList'];

            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center">' . $irrr . '</td>';
            $output .= '<td class="text-center">' . $fetchData['invno'] . '</td>';
            $output .= '<td >' . $fetchData['organisation'] . '</td>';
            $output .= '<td >' . $fetchData['pname'] . '</td>';
            $output .= '<td >' . $fetchData['spname'] . '</td>';

            $output .= '<td class="text-left">';
            if (!empty($drListSub)) {
                $output .= '<ul class="list-group mb-0">';
                foreach ($drListSub as $drNames) {
                    $output .= '<li class="list-group-item p-1">' . $drNames . '</li>';
                }
                $output .= '</ul>';
            }
            $output .= '</td>';
            $output .= '<td class="text-left">';
            if (!empty($crListSub)) {
                $output .= '<ul class="list-group mb-0">';
                foreach ($crListSub as $crName) {
                    $output .= '<li class="list-group-item p-1">' . $crName . '</li>';
                }
                $output .= '</ul>';
            }
            $output .= '</td>';

            $output .= '<td class="text-right">' . $fetchData['InvAmount'] . '</td>';
            $output .= '<td class="text-center ">' . $fetchData['InvDAte'] . '</td>';
            $output .= '<td class="text-center">' . $fetchData['createdBy'] . '</td>';
            $output .= '<td class="text-center ">' . $fetchData['entry_date'] . '</td>';

            $output .= '<td class="text-center fw-bold"><span class="' . $fetchData['ststyle'] . ' ' . $fetchData['stsbatch'] . '" style="width:100%">' . $fetchData['stname'] . '</span></td>';
            $output .= '<td class="text-center ' . $fetchData['detststyle'] . '">' . $fetchData['stsdetails'] . '</td>';
            $output .= '<td class="text-center"><a href="vw_adjustment_inv.php?id=' . $fetchData['parentTableId'] . '&prv=lst2" class="btn btn-success btn-xs" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> View </a> </td></tr>';
            $irrr++;
        }
        if (count($AdjApvDataAry) == '') {
            $output .= '<tr align="center"><td colspan="10" ><b style="color:red;">" There is no data available at this time. Please try again later !! "</b></td></tr>';
        }
    } else {
        $output .= '<tr align="center"><td colspan="14"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
    }
} else if ($pageName == 'Alldata') {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {

            $parentTableId = $fetchp->AdjId;
            $invno = $fetchp->adj_no;
            $organisation = $fetchp->organisation;
            $InvAmount = $db->formatIndianCurrencySP($fetchp->InvAmount, '1');
            $InvDAte = date($SiteDateFrmt, strtotime($fetchp->entry_date));
            $entry_date = date($SiteDateFrmt, strtotime($fetchp->manualdate));
            $enterby = $fetchp->enterby;
            $empcode = $fetchp->empcode;
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            if(empty($pname)) $pname = '<p class="text-danger">Not Available</p>';
            if(empty($spname)) $spname = '<p class="text-danger">Not Available</p>';
            $status = $fetchp->status;
            $stageNo = $fetchp->stageNo;
            $deptid = getdeptid($con, $empcode);

            if ($status == 0 || $status == 2) {
                $stsdetails = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, $InvAmount, $empcode, 'adjustment_actn_history', 'adj_id', 'createdBy', 'status', 'id', $parentTableId, 'stageNo');
            } else {
                $stsdetails = statuswithother($con, 'adjustment_actn_history', 'adj_id', $parentTableId, $status, 'createdBy', 'status');
            }
            $stname = getstatus($con, 'adjustment_actn_history', 'adj_id', $parentTableId, 'remark', 'status');
            if ($stname == 'Not Available' && $status == 0) $stname = 'Pending';

            $SpStatusFun  = getStsandStsdtlsStyle($status);
            $ststyle = $SpStatusFun['ststyle'];
            $stsbatch = $SpStatusFun['stsbatch'];
            $detststyle = $SpStatusFun['detststyle'];

            $drList = [];
            $crList = [];
            $name = '';
            $col_nms = '';

            // Fetch credit and debit details
            $result = mysqli_query($con, "SELECT * FROM adjustment_entry_details WHERE adj_id='$parentTableId'");
            while ($fetchp = mysqli_fetch_object($result)) {
                $dc_typ = $fetchp->dc_typ;  // Debit or Credit 
                $inv_typ = $fetchp->inv_typ;  // Particular or Category
                $nm = $fetchp->nm;  // Head type or name
                $dbt = $fetchp->dbt;  // Debit amount
                $crdt = $fetchp->crdt;  // Credit amount


                $getbmsqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype`  WHERE id='$inv_typ' AND `status`='1'");
                while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                    $id = $fthbms->id;
                    $subtypenm = $fthbms->subtypenm;
                    $lnkwith = $fthbms->lnkwith;
                    $col_nm = $fthbms->col_nm;
                }
                if ($col_nm != '') {
                    $qury = mysqli_query($con, "SELECT id,$col_nm FROM $lnkwith WHERE id='$nm'");
                    while ($row = mysqli_fetch_object($qury)) {
                        $col_nms = $row->$col_nm;
                    }
                } else $col_nms = "NA";

                $trans_for1 = $fetchp->trans_for;
                if ($inv_typ == 12 && $trans_for1 == 2) {
                    $trans_for = 'RESCO';
                    $prj = $fetchp->prj;
                    $subprj = $fetchp->subprj;
                    $unit = $fetchp->unit;
                    /* get project name*/
                    $get_prj = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE id='$prj' ");
                    $fthprj = mysqli_fetch_object($get_prj);
                    $project_name = $fthprj->pname;
                    /* get sub project name*/
                    $get_subprj = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE id='$subprj' ");
                    $fth_subprj = mysqli_fetch_object($get_subprj);
                    $sub_prjname = $fth_subprj->spname;
                    /* get unit name*/
                    $get_untdtls = mysqli_query($con, "SELECT `id`, `unitname` FROM `resco_unitbill` WHERE `id`='$unit'");
                    $ftch_untdtls = mysqli_fetch_object($get_untdtls);
                    $unit_name = $ftch_untdtls->unitname;
                    $name = "<b>". $col_nms . " (Client),  </b>" . $trans_for . " (Type)," . $project_name . " (Project), " . $sub_prjname . " (Subproject), " . $unit_name . " (Unit)";
                } else if ($inv_typ == 12 && $trans_for1 == 1) {
                    $trans_for = 'EPC';
                    $name = "<b>".  $col_nms . " (Client), </b>" . $trans_for . " (Type)";
                } else $name = "<b>" . $col_nms . "</b>";



                // Categorize into Credit or Debit columns
                if ($dc_typ == '1') {
                    $drList[] = "{$subtypenm} -> " . " {$name}  ( " . $db->formatIndianCurrencySP($dbt, '1') . " )";
                } elseif ($dc_typ == '2') {
                    $crList[] = "{$subtypenm} -> " . "{$name} ( " . $db->formatIndianCurrencySP($crdt, '1') . " )";
                }
            }

            // Generate table row
            $output .= '<tr style="vertical-align:middle">';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . $invno . '</td>';
            $output .= '<td>' . $organisation . '</td>';
            $output .= '<td>' . $pname . '</td>';
            $output .= '<td>' . $spname . '</td>';

            $output .= '<td class="text-left">';
            if (!empty($drList)) {
                $output .= '<ul class="list-group mb-0">';
                foreach ($drList as $drNames) {
                    $output .= '<li class="list-group-item p-1">' . $drNames . '</li>';
                }
                $output .= '</ul>';
            }
            $output .= '</td>';
            $output .= '<td class="text-left">';
            if (!empty($crList)) {
                $output .= '<ul class="list-group mb-0">';
                foreach ($crList as $crName) {
                    $output .= '<li class="list-group-item p-1">' . $crName . '</li>';
                }
                $output .= '</ul>';
            }
            $output .= '</td>';
            $output .= '<td class="text-right">' . $InvAmount . '</td>';
            $output .= '<td class="text-center">' . $InvDAte . '</td>';
            $output .= '<td>' . $enterby . '</td>';
            $output .= '<td class="text-center">' . $entry_date . '</td>';
            $output .= '<td class="text-center fw-bold"><span class="' . $ststyle . ' ' . $stsbatch . '" style="width:100%">' . $stname . '</span></td>';
            $output .= '<td class="text-center ' . $detststyle . '">' . $stsdetails . '</td>';

            // Actions
            $output .= '<td class="text-center">';
            if (($status == 0 || $status == 3) && $sessionid == $empcode) {
                $output .= '<a href="adjustmentInv_edit.php?id=' . $parentTableId . '&prv=lst1" class="btn btn-warning btn-xs m-0 mr-1 mb-1" onclick="storeCurrentPageURL()"> <i class="fa-solid fa-pen-to-square"></i> Edit</a>';
                $output .= '<a href="vw_adjustment_inv.php?id=' . $parentTableId . '&prv=lst1" class="btn btn-success btn-xs m-0" onclick="storeCurrentPageURL()"> <i class="fa-solid fa-eye"></i> View</a>';
            } else {
                $output .= '<a href="vw_adjustment_inv.php?id=' . $parentTableId . '&prv=lst1" class="btn btn-success btn-xs" onclick="storeCurrentPageURL()"> <i class="fa-solid fa-eye"></i> View</a>';
            }
            $output .= '</td>';
            $output .= '</tr>';

            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="14"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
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
$response["text"] = $approverarray;

echo json_encode($response);
