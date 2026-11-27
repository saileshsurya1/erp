<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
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

    $url = "finance/LC_Processing/lc_pending/lc_Assignmnt_list_apvl.php?tab_t=pen38";
    $menuid = getMenuById($con, $url);

    $table = "fin_lcasgn_aprv"; // history
    $fieldname = "fin_lcasgn_id"; // history
    $refcolmn = "aprv_status"; // history
    $stage_nm = "stage_no"; // history
    $getfield_id = "aprver_id";  // history
    $group_id_nm = "group_id"; // history
    $stagenocol = "stage_no"; // main
    $statuscol = "aprv_status"; // main
    $main_table_nm = 'fin_lcasgn'; // main
    $main_table_stat_nm = 'aprv_status'; // main
    $main_table_stg_nm = 'current_stage'; // main
    $tblid = 'id';
    $getfield = "remark";
    $color = 'color:green';

if($pageName == 'pen38'){
    //echo $query;exit;
    if ($total_data > 0) {

        $i = $start + 1;
        $statement = mysqli_query($con, $query);
        $mArray=[];
        while ($fetch = mysqli_fetch_object($statement)) {

            $stat = $fetch->aprv_status;
            $stage_no = $fetch->current_stage;

            $refid = $fetch->id;
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $approver_array = [];
            $project_id = $fetch->pr_id;
            $subproj_id = $fetch->spr_id;
            $orgn_id = $fetch->orgid;
            $request_amount = $fetch->totalinvcamnt;

            $created_date = $fetch->created_on;
            $created_datefomat = getdateformat($con); // D-M-Y
            $create_dt = date($created_datefomat, strtotime($created_date));
            $rate = number_format($fetch->totalinvcamnt, 2);

            /* function to get status */
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
            $where = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
            $hist_status = getDbResult($con, $refcolmn, $table, $where);
            $group_id = getDbResult($con,$group_id_nm , $table, $where);

            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id,$group_id_nm,$group_id);
            $approver_array[] = $employeeid;

            /* function to get next approver */
            if ($stat == 1) {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                $badgeClass = 'badgeapproved';
                $bgColor = '#4ee1043d';
                $fontColor = '#419f0f';
                $color1 = 'primary';
            } elseif ($stat == 0 || $stat == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id,$group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                $badgeClass = 'badgepending';
                $bgColor = '#fbb10f3d';
                $fontColor = '#cf8e09';
                $color1 = '#e8a807';
            } elseif ($stat == 6) {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                $badgeClass = 'badgecancelled';
                $bgColor = '#f5c0cd';
                $fontColor = '#ed063ed6';
                $color1 = 'red';
            } elseif ($stat == 4) {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                $badgeClass = 'badgereview';
                $bgColor = '#e7e7ff';
                $fontColor = '#696cff';
                $color1 = 'blue';
            } elseif ($stat == 3) {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                $badgeClass = 'badgereview';
                $bgColor = '#ffbe93';
                $fontColor = '#a74402';
                $color1 = '#fc5603';
            }
            $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $refcolmn, $request_amount);
            if ($fetch->fin_inst_type == 'NBFC/Others') {
                $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=" . $fetch->bank_nbfc_id . " AND `status`='1'");
                $gtnbfc = mysqli_fetch_object($nbfcqr);
                $institutename = $gtnbfc->nbfcname;
            }

            if ($fetch->fin_inst_type == 'Bank') {
                $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $fetch->bank_nbfc_id);
                $getbnkname = mysqli_fetch_object($bnknameqry);
                $institutename = $getbnkname->bankname;
            }

            if ($fetch->account_no != '') {
                $account_no = $fetch->account_no;
            } else {
                $bank_account = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE orgid='" . $fetch->orgid . "' AND id='" . $fetch->fin_bankacc_id . "' AND `status`='1' ORDER BY `accnm` ASC");
                $getbnk_acc = mysqli_fetch_object($bank_account);
                $account_name = $getbnk_acc->accnm;
                $account_no = $getbnk_acc->accntnum . "(" . $account_name . ")";
            }


            if ($fetch->do_exp >= $today_date) {
                $show = "<br><b style='color:blue;'>(Live Loan Limit)</b>";
            } else {
                $show = "<br><b style='color:red;'>(Expired Loan Limit)</b>";
            }
            

            
            if($fetch->id != ''){
                $payment_assgn = mysqli_query($con, "SELECT lcasgnid, paid_status, IFNULL(NULLIF(TRIM(payment_id), ''), 0) AS payment_id FROM fin_lcasgn_dtls WHERE lcasgnid = '" . $fetch->id . "'");
                $getaccnt_sts = mysqli_fetch_object($payment_assgn);
                $paid_value = $getaccnt_sts->paid_status;
                $payment_id = $getaccnt_sts->payment_id;
                $lcasgn_id = $getaccnt_sts->lcasgnid;
                
                if($paid_value == '0'){
                    $paidstatus = "Not Paid";
                }else{
                    $paidstatus = "Paid";
                }
                
                if($payment_id == '0'){
                    $paymnt_aasign = "Payment Assignment Pending";
                }else{
                    $paymnt_aasign = "Payment Assigned";
                }
                
                $fetch_LCEdata = mysqli_query($con, "SELECT lcrreqnum FROM fin_lce WHERE id = '$fetch->lcnumid'"); 
                $getLceData = mysqli_fetch_object($fetch_LCEdata);
                $lc_req_id = $getLceData->lcrreqnum;
                
                $fetch_LCdisc = mysqli_query($con, "SELECT b.lcd_uniqueId FROM fin_lc_discunt b  WHERE b.lc_no_id = '$fetch->lcnumid'");
                $getLcDisc = mysqli_fetch_object($fetch_LCdisc);
                
                $lc_discount = (!empty($getLcDisc->lcd_uniqueId)) ? $getLcDisc->lcd_uniqueId : "Not Available";
                
                
                $fetchLCR = mysqli_query($con, "SELECT id,lcrno FROM fin_lcr WHERE id = '$lc_req_id'");
                $getLCR = mysqli_fetch_object($fetchLCR);
                $lc_req = (!empty($getLCR->lcrno)) ? $getLCR->lcrno : "Not Available";
                
            }
            
            $approver_values = explode(',', $approver_array[0]);
            $rows = [];

            if (in_array($sessionid, $approver_values)) {

                if (($fetch->aprv_status == '0' || $fetch->aprv_status == '3') && $fetch->created_by == $sessionid && ($hist_status != '99' && $hist_status != '92')) {
                    $edit_button = (($fetch->aprv_status == '0') || ($fetch->aprv_status == '3')) ? '<a href="../lcasgnentry.php?lcnumid=' . $fetch->lcnumid . '&id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';
                } else {
                    $edit_button = '';
                }


                $view_button = '<a href="../lcasgnview.php?lcnumid=' . $fetch->lcnumid . '&id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-0 mr-1"><i class="fa-solid fa-eye"></i>View</a>';

                $sPaRy = [
                            'sl' => '$sree' .$fetch->aprv_status,
                            'lc_discount' => $lc_discount,
                            'lc_req' => $lc_req,
                            'lcnum' => $fetch->lcnum,
                            'organ' => $fetch->organisation,
                            'limits_type' => $fetch->limits_type,
                            'institutename' => $institutename,
                            'account_no' => $account_no,
                            'purpose' => ucwords(strtolower($fetch->purpose)),
                            'supplier_name' => ucwords(strtolower($fetch->party_name)),

                            'create_Date' => $create_dt,
                            'fullname' => $fetch->fullname,
                            
                            'paidsts' => $paidstatus,
                            'paymntasgn' => $paymnt_aasign,

                            'sanc_id_name' => $fetch->sanc_id_name . $show,
                            'rate' => 'Rs ' . $rate,
                            'status' => '<span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span>',
                            'data' => '<font color="' . $color1 . '">' . $data . '</font>',
                            'parallel_stageremark' => '<font color="#fc032d">' . $parallel_stageremark . '</font>',
                            'actions' => $edit_button . $view_button
                            
                            
                    ];
                $i++;
                $mArray[] = $sPaRy;
            }
        }
        // Generate output rows
        $total_data = count($mArray);
        $l = $start + 1;
        for ($a = $start; $a < min($start + $limit, $total_data); $a++) { // Fixed $i to $a
        
            $sArray = $mArray[$a];
            $output .= '<tr>';
            $output .= '<td class="text-center">' . $l . '</td>';
            $output .= '<td class="text-center">' . $sArray['lc_req'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['lcnum'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['lc_discount'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['organ'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['limits_type'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['institutename'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['account_no'] . '</td>';
             $output .= '<td class="text-center">' . $sArray['purpose'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['supplier_name'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['sanc_id_name'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['rate'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['create_Date'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['fullname'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['paymntasgn'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['paidsts'] . '</td>';

            $output .= '<td class="text-center">' . $sArray['status'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['data'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['parallel_stageremark'] . '</td>';
            $output .= '<td class="text-center">' . $sArray['actions'] . '</td>';
            $output .= '</tr>';
            $l++;
        }
        
    } else {
        $output .= '<tr align="center"><td colspan="14"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
    }
}else{
    
    if ($total_data > 0) {

        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            
            $stat = $fetch->aprv_status;
            $stage_no = $fetch->current_stage;

            $refid = $fetch->id;
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $approver_array = [];
            $project_id = $fetch->pr_id;
            $subproj_id = $fetch->spr_id;
            $orgn_id = $fetch->orgid;
            $request_amount = $fetch->totalinvcamnt;

            $created_date = $fetch->created_on;
            $created_datefomat = getdateformat($con); // D-M-Y
            $create_dt = date($created_datefomat, strtotime($created_date));
            $rate = number_format($fetch->totalinvcamnt, 2);

            /* function to get status */
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
            $where = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
            $hist_status = getDbResult($con, $refcolmn, $table, $where);
            $group_id = getDbResult($con,$group_id_nm , $table, $where);

            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id,$group_id_nm,$group_id);
            $approver_array[] = $employeeid;

            /* function to get next approver */
            if ($stat == 1) {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                $badgeClass = 'badgeapproved';
                $bgColor = '#4ee1043d';
                $fontColor = '#419f0f';
                $color1 = 'primary';
            } elseif ($stat == 0 || $stat == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id,$group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                $badgeClass = 'badgepending';
                $bgColor = '#fbb10f3d';
                $fontColor = '#cf8e09';
                $color1 = '#e8a807';
            } elseif ($stat == 6) {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                $badgeClass = 'badgecancelled';
                $bgColor = '#f5c0cd';
                $fontColor = '#ed063ed6';
                $color1 = 'red';
            } elseif ($stat == 4) {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                $badgeClass = 'badgereview';
                $bgColor = '#e7e7ff';
                $fontColor = '#696cff';
                $color1 = 'blue';
            } elseif ($stat == 3) {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                $badgeClass = 'badgereview';
                $bgColor = '#ffbe93';
                $fontColor = '#a74402';
                $color1 = '#fc5603';
            }
            $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $refcolmn, $request_amount);

            if ($fetch->fin_inst_type == 'NBFC/Others') {
                $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=" . $fetch->bank_nbfc_id . " AND `status`='1'");
                $gtnbfc = mysqli_fetch_object($nbfcqr);
                $institutename = $gtnbfc->nbfcname;
            }

            if ($fetch->fin_inst_type == 'Bank') {
                $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $fetch->bank_nbfc_id);
                $getbnkname = mysqli_fetch_object($bnknameqry);
                $institutename = $getbnkname->bankname;
            }

            if ($fetch->account_no != '') {
                $account_no = $fetch->account_no;
            } else {
                $bank_account = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE orgid='" . $fetch->orgid . "' AND id='" . $fetch->fin_bankacc_id . "' AND `status`='1' ORDER BY `accnm` ASC");
                $getbnk_acc = mysqli_fetch_object($bank_account);
                $account_name = $getbnk_acc->accnm;
                $account_no = $getbnk_acc->accntnum . "(" . $account_name . ")";
            }
            

            if ($fetch->do_exp >= $today_date) {
                $show = "<br><b style='color:blue;'>(Live Loan Limit)</b>";
            } else {
                $show = "<br><b style='color:red;'>(Expired Loan Limit)</b>";
            }
            
            if($fetch->id != ''){
                $payment_assgn = mysqli_query($con, "SELECT lcasgnid, paid_status, IFNULL(NULLIF(TRIM(payment_id), ''), 0) AS payment_id FROM fin_lcasgn_dtls WHERE lcasgnid = '" . $fetch->id . "'");
                $getaccnt_sts = mysqli_fetch_object($payment_assgn);
                $paid_value = $getaccnt_sts->paid_status;
                $payment_id = $getaccnt_sts->payment_id;
                $lcasgn_id = $getaccnt_sts->lcasgnid;
                
                if($paid_value == '0'){
                    $paidstatus = "Not Paid";
                }else{
                    $paidstatus = "Paid";
                }
                
                if($payment_id == '0'){
                    $paymnt_aasign = "Payment Assignment Pending";
                }else{
                    $paymnt_aasign = "Payment Assigned";
                }
                
                $fetch_LCEdata = mysqli_query($con, "SELECT lcrreqnum FROM fin_lce WHERE id = '$fetch->lcnumid'"); 
                $getLceData = mysqli_fetch_object($fetch_LCEdata);
                $lc_req_id = $getLceData->lcrreqnum;
                
                $fetch_LCdisc = mysqli_query($con, "SELECT b.lcd_uniqueId FROM fin_lc_discunt b  WHERE b.lc_no_id = '$fetch->lcnumid'");
                $getLcDisc = mysqli_fetch_object($fetch_LCdisc);
                
                $lc_discount = (!empty($getLcDisc->lcd_uniqueId)) ? $getLcDisc->lcd_uniqueId : "Not Available";
                
                
                $fetchLCR = mysqli_query($con, "SELECT id,lcrno FROM fin_lcr WHERE id = '$lc_req_id'");
                $getLCR = mysqli_fetch_object($fetchLCR);
                $lc_req = (!empty($getLCR->lcrno)) ? $getLCR->lcrno : "Not Available";
                
            }

            if (($fetch->aprv_status == '0' || $fetch->aprv_status == '3') && $fetch->created_by == $sessionid && ($hist_status != '99' && $hist_status != '92')) {
                $edit_html = (($fetch->aprv_status == '0') || ($fetch->aprv_status == '3')) ? '<a href="lcasgnentry.php?lcnumid=' . $fetch->lcnumid . '&id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';
            } else {
                $edit_html = '';
            }
            $created_by = getAllemployeedetails($con, $empid, $isExcelExport = false);

            $output .= '<tr>';
            $output .= '<td>' . $i . '</td>';
            $output .= '<td>' . $lc_req . '</td>';
            $output .= '<td>' . $fetch->lcnum . '</td>';
            $output .= '<td>' . $lc_discount . '</td>';
            $output .= '<td>' . $fetch->organisation . '</td>';
            $output .= '<td class="text-center">' . $fetch->limits_type . '</td>';
            $output .= '<td style="text-align:center">' . $institutename . '</td>';
            $output .= '<td>' . $account_no . '</td>';
            $output .= '<td>' . ucwords(strtolower($fetch->purpose)) . '</td>';
            $output .= '<td>' . ucwords(strtolower($fetch->party_name)) . '</td>';
            $output .= '<td class="text-center">' . $fetch->sanc_id_name . $show . '</td>';
            
            $output .= '<td class="text-center">' . 'Rs ' . $rate . '</td>';
            $output .= '<td class="text-center">' . $create_dt . '</td>';
            $output .= '<td class="text-center">' . $created_by . '</td>';
            $output .= '<td class="text-center">' . $paymnt_aasign . '</td>';
            $output .= '<td class="text-center">' . $paidstatus . '</td>';
            $output .= '<td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>';
            $output .= '<td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
            $output .= '<td class="text-center"><font color="#fc032d">' . $parallel_stageremark . '</font></td>';
            
            $output .= '<td style="text-align:center">' . '<a href="../lcasgnview.php?lcnumid=' . $fetch->lcnumid . '&id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-0 mr-1"><i class="fa-solid fa-eye"></i>View</a>' . $edit_html . '</td>';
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
$output1 .= $sr_flink  . $page_link  . $sa_llink;
$output1 .= '</ul>
        </nav>
    </div>
</div>';

$response["tbl"] = $output;
$response["pgHtml"] = $output1;
echo json_encode($response);
