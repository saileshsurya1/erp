<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
//echo mysqli_error($con);
$action = $_REQUEST['action'];
// print_r($_POST); exit();
if ($action == "value_evaluation_approval") {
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

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $output = "";
    $output1 = "";
    $wherecon = "";
    $wherecon1 = "";
    $all_data_arr = array();

    $menuid = $_POST['menuid'];
    $org_id = $_POST['org_id'];
    $prj_id = $_POST['p_id'];
    $subprj_id = $_POST['sub_id'];
    $bill_id = $_POST['bill_id'];
    $created_id = $_POST['created_id'];
    $from_dt = $_POST['from_dt'];
    $to_dt = $_POST['to_dt'];
    $sts = $_POST['sts'];
    $searchall = trim($_POST['searchall']);
    $tab_listdata =  $_POST['tab_listdata'];

   
    if ($org_id != "") {
        $wherecon .= "AND o.id='$org_id' ";
    } else if ($prj_id != "") {
        $wherecon .= "AND p.id='$prj_id' ";
    } else if ($subprj_id != "") {
        $wherecon .= "AND sp.id='$subprj_id' ";
    } else if ($bill_id != "") {
        $wherecon .= "AND x.id='$bill_id' ";
    } else if ($sts != "") {
       $wherecon .= "AND x.`approved_status`='$sts' ";
    } else if ($created_id != "") {
        $wherecon .= "AND x.create_by='$created_id' ";
    }  else {
        $wherecon .= "";
    }

    //-status
    if ($sts != '') {
        if ($sts == '0') {
            $wherecon .= " AND x.approved_status IN ('0','2')";
        } else {
            $wherecon .= " AND x.approved_status='" . $sts . "'";
        }
    }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(x.`present_date`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
    }
    //- for all search
    if ($searchall != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date !== false) {
                // Successfully parsed the date
                $searchall1 = $date->format('Y-m-d');
                $wherecon .= " AND date(x.present_date) = '" . $searchall1 . "'";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            $wherecon .= " AND (
                    o.organisation LIKE '%$searchall%' OR
                    p.pname LIKE '%$searchall%' OR 
                    sp.spname LIKE '%$searchall%' OR 
                    x.billing_name LIKE '%$searchall%' OR
                    m.fullname LIKE '%$searchall%' OR
                    x.unit_value LIKE '%$searchall%' OR
                    x.gst LIKE '%$searchall%' OR
                    x.basic_amount LIKE '%$searchall%' OR
                    x.gst_amount LIKE '%$searchall%' OR
                    x.cmc_per LIKE '%$searchall%' OR
                    x.unique_id LIKE '%$searchall%' 
                )";
        }
    }
    if ($tab_listdata == "recheck_tab") {

        $wherecon1 .= " AND x.`approved_status` ='3' AND x.`approved_by`='$sessionid' ";
    } else if ($tab_listdata == "hold_tab") {

        $wherecon1 .= " AND x.`approved_status` ='4' AND x.`approved_by`='$sessionid' ";
    } else {
        $sql = "SELECT s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s RIGHT JOIN module_approval_matrix_details m on s.id = m.parent_id INNER JOIN module_approval_employee_details d on d.parent_id = m.id WHERE s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
        $res = mysqli_query($con, $sql);
        $stage_details = mysqli_fetch_object($res);
        $stage_no = $stage_details->stage_no;
        $prllel_id = $stage_details->is_parallel;
        $min_amnt = $stage_details->min_amt;
        $max_amnt = $stage_details->max_amt;
        $totalapprovalstage =  getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);

        if ($stage_no == 0) {

            if ($prllel_id == '1') {
                $stagevalue = $totalapprovalstage - 1;
                $wherecon1 .= " AND x.`approved_status` IN ('0','2') AND (x.apprv_stage = '" . $stagevalue . "' OR x.apprv_stage < '" . $stagevalue . "')";
            } else {
                $wherecon1 .= " AND x.`approved_status` IN ('0','2') ";
            }
        } else {
            if ($prllel_id == '1') {
                $stagevalue = $stage_no - 1;
                $stageval = $totalapprovalstage - 1;
                $wherecon1 .= " AND x.`approved_status` IN ('0','2') AND (x.apprv_stage = '" . $stagevalue . "' OR x.apprv_stage = '" . $stageval . "')";
            } else {
                $wherecon1 .= " AND x.`approved_status` IN ('0','2') ";
            }
        }
    }
    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }
    $test = "SELECT  x.*,
            x.id as main_id,
            p.`pname`,
            sp.`spname`, 
            m.fullname,
            o.`organisation`
        FROM 
             `main_valuation_add` x
        LEFT JOIN 
            `prj_project` p ON x.`project_id` = p.`id`
        LEFT JOIN 
            `prj_subproject` sp ON x.`subproject_id` = sp.`id`
        LEFT JOIN 
            `mstr_emp` m ON x.`create_by` = m.`id`
        LEFT JOIN 
            `prj_organisation` o ON x.`org_id` = o.`id`
       
         WHERE  x.`status` = '1' $wherecon $wherecon1 $order_by ";


    $result1 = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    if ($total_data > 0) {
        $i = $start + 1;

        while ($fetchp = mysqli_fetch_object($result1)) {
            $main_id = $fetchp->main_id;
            $unique_id=$fetchp->unique_id;
            $present_date = date('d-m-Y H:i:s A', strtotime($fetchp->present_date));
            $org_name = $fetchp->organisation; 
            $prj_id = $fetchp->project_id;
            $subprj_id = $fetchp->subproject_id;
            $prj_nm = $fetchp->pname;
            $subprj_nm = $fetchp->spname;
            $created_by = $fetchp->create_by;
            $cmc_value = $fetchp->unit_value;
            $gst = $fetchp->gst;
            $basic_amount = $fetchp->basic_amount;
            $gst_amount = $fetchp->gst_amount;
            $cmc_per = $fetchp->cmc_per;
            $billing_name = $fetchp->billing_name;
            $created_byName = $fetchp->fullname;
            $approve_status = $fetchp->approved_status;
            $approved_by = $fetchp->approved_by;
            $stage_no = $fetchp->apprv_stage;
            $status = $fetchp->status;
            $org_id = $fetchp->org_id;

            $histrytable = "main_valuation_aprrove"; //- history table 
            $history_fornid = "prjm_id";
            //$maintbl_id = $main_id; // - main table id
            $histry_apvlid = "approve_by"; //= history table approve_status by id
            $histry_act_status = 'status'; //= history table where approve_status status store
            $histry_remrk = "remark"; //history table 
            $stagenocol = "apvl_stage"; //- history table stage no
            $request_amount = "";
            $main_id_name = 'id';
            //$org_id = '';
            //$subprj_id="";
            $deptid = getdeptid($con, $created_by);
            if ($approve_status == '0' || $approve_status == '2') {
                $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol,$org_id);

                $labelcolor = 'style="color:#cf8e09';
                $style = 'class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;"';
            } else {
                $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                if ($approve_status == '1') {
                    $labelcolor = 'style="color:#419f0f"';
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                }
                if ($approve_status == '3') {
                    $labelcolor = 'style="color:#a74402"';
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                }
                if ($approve_status == '6') {
                    $labelcolor = 'style="color:#ed063ed6"';
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                }
                if ($approve_status == '4') {
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                }
            }

            if ($approve_status == '0') {
                $stat = 'Request Raised';
                $labelcolor = 'style="color:#cf8e09';
            } else {
                $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                if ($approve_status == 1) {
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                    $labelcolor = 'style="color:#419f0f"';
                }
                if ($approve_status == 2) {
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#cf8e09';
                }
                if ($approve_status == 3) {
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#a74402"';
                }
                if ($approve_status == '6') {
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                    $labelcolor = 'style="color:#ed063ed6"';
                }
                if ($approve_status == '4') {
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                }
            }

            $view_html = '<a href="vw_cmc_valuation_apprv.php?id=' . $main_id . ' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

            $approver = checkbutton($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol,$org_id);
            $approvers_array = explode(',', $approver);
            //    print_r($approver);exit;

            if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") {
                $all_data_arr[] = array(
                    //  "id" => $main_id,
                     "unique_id" => $unique_id,
                    "present_date" => $present_date,
                    "create_by" => $created_byName,
                    "organisation" => $org_name,
                    "pname" => $prj_nm,
                    "spname" => $subprj_nm,
                    "bill_id" => $bill_id,
                    "cmc_value" => $cmc_value,
                    "gst" => $gst,
                    "basic_amount" => $basic_amount,
                    "gst_amount" => $gst_amount,
                    "cmc_per" => $cmc_per,
                    "billing_name" => $billing_name,
                    //"created_on" => $created_on,
                    "approved_status" => $approve_status,
                    "apprv_stage" => $stage_no,
                    "approved_by" => $approved_by,
                    "status" => $status,
                    // "ip_address" => $ip_address,
                    "status_all" => '<span ' . $style . ' data-toggle="tooltip" data-placement="top" title="' . $stat . '"><b>' . $stat . '</b></span>',
                    "data_all" => '<span ' . $labelcolor . '"><b>' . $data . '</b></span>',
                    "action_html_all" => $view_html,
                );
                $i++;
            } else {
                if (in_array($sessionid, $approvers_array)) {
                    $all_data_arr[] = array(
                        //"id" => $main_id,
                         "unique_id" => $unique_id,
                        "present_date" => $present_date,
                        "create_by" => $created_byName,
                        "organisation" => $org_name,
                        "pname" => $prj_nm,
                        "spname" => $subprj_nm,
                        "cmc_value" => $cmc_value,
                        "gst" => $gst,
                        "basic_amount" => $basic_amount,
                        "gst_amount" => $gst_amount,
                        "cmc_per" => $cmc_per,
                        "billing_name" => $billing_name,
                        // "created_on" => $created_on,
                        "approved_status" => $approve_status,
                        "apprv_stage" => $stage_no,
                        "approved_by" => $approved_by,
                        "status" => $status,
                        // "ip_address" => $ip_address,
                        "status_all" => '<span ' . $style . ' data-toggle="tooltip" data-placement="top" title="' . $stat . '"><b>' . $stat . '</b></span>',
                        "data_all" => '<span ' . $labelcolor . '"><b>' . $data . '</b></span>',
                        "action_html_all" => $view_html,
                    );
                    $i++;
                }
                //$total_data=count($all_data_arr);
            }
        }
    }

    $ke = $sl = 0;
    $end = $limit * $page;
    if ($total_data > 0) {
        foreach ($all_data_arr as $key => $value) {
            $sl++;
            if ($ke >= $start && $ke < $end) {
                $output .= '
            <tr>
                <td>' . $sl . '</td>
                 <td>' . $value['unique_id'] . '</td>
                <td>' . $value['present_date'] . '</td>
                <td>' . $value['create_by'] . '</td>
                <td>' . $value['organisation'] . '</td>
                <td>' . $value['pname'] . '</td>
                <td>' . $value['spname'] . '</td>
                <td>' . $value['cmc_value'] . '</td>
                <td>' . $value['gst'] . '% </td>
                <td>' . $value['basic_amount'] . '</td>
                <td>' . $value['gst_amount'] . '</td>
                <td>' . $value['cmc_per'] . '</td>
                <td>' . $value['billing_name'] . '</td>
                <td>' . $value['status_all'] . '</td>
                <td>' . $value['data_all'] . '</td>
                <td>' . $value['action_html_all'] . '</td>

            </tr>';
            }
            $ke++;
        }
        if ($sl == 0) {
            $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
    } else {
        $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
    }
    //echo $table_data;
    //echo $count_num ;
    //changes end here 

    //$end = $limit * $page;
    $string = "Showing " . $start . " to " . $end . " of " . $sl . " entries";

    $output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination">';

    $total_links = ceil($sl / $limit);
    $previous_link = '';
    $next_link = '';
    $page_link = '';

    //echo $total_links;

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
                            </li>';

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
                                </li>';
            } else {
                $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
        } else {
            if ($page_array[$count] == '...') {
                $page_link .= '
                            <li class="page-item disabled">
                                <a class="page-link" href="#">...</a>
                            </li>';
            } else {
                $page_link .= '
                            <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
        }
    }

    $output1 .= $previous_link . $page_link . $next_link;
    $output1 .= '
                </ul>
            </nav>
        </div>
    </div>
</div>';

    //$response["tbl"] = $d;
    //$response["tbl"] = $query ;
    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
