<?php
require_once('../../../auth.php');
require_once('../../../config.php');
//echo mysqli_error($con);
$action = $_REQUEST['action'];
//print_r($_POST); exit();
if ($action == "add_sitereport") {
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
    //$menuid = $_POST['menuid'];
    $cmplnt_assignto = $_POST['cmplnt_assignto'];
     $comp_type = $_POST['comp_type'];
    $ticket_num = $_POST['ticket_num'];
    $prj_id = $_POST['p_id'];
    $subprj_id = $_POST['sub_id'];
    $created_id = $_POST['created_id'];
    // echo  $cmcpr_no; exit;
    $from_dt = $_POST['from_dt'];
    $to_dt = $_POST['to_dt'];
    $sts = $_POST['sts'];
    $searchall = trim($_POST['searchall']);
    $tab_listdata =  $_POST['tab_listdata'];
    

    if ($ticket_num != "") {
        $wherecon .= "AND x.ticket_number = '$ticket_num'";
        // echo  $wherecon;
    } else if (!empty($cmplnt_assignto)) {
          $safe_id = addslashes($cmplnt_assignto);  // addslashes() escapes any special characters (like ', ", \, or NULL)
            $wherecon .= " AND x.ticket_number IN (
                SELECT ticket_number FROM main_complaints_assigned_to 
                WHERE cmplnt_assignedto = '$safe_id'
            )";
    }else if ($comp_type != "") {
        $wherecon .= "AND b.cname='$comp_type' ";
    }
     else if ($prj_id != "") {
        $wherecon .= "AND y.pname='$prj_id' ";
    } else if ($subprj_id != "") {
        $wherecon .= "AND c.spname='$subprj_id' ";
    }
    
    // created id 
    else if ($created_id != "") {
        $wherecon .= "AND x.complaintby_id='$created_id' ";
    } else {
        $wherecon .= " AND x.ticket_number IN (
                SELECT ticket_number FROM main_complaints_assigned_to 
                WHERE cmplnt_assignedto = '$sessionid')";
        //echo  $wherecon;
    }
    // $wherecon .= "AND a.cmplnt_assignedto='$sessionid'";

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(x.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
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
                $wherecon .= " AND date(x.`created_on`) = '" . $searchall1 . "'";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            // Check if the input is a number with commas (e.g., 195,000.00)
            // Treat as a text search if not a number
            $wherecon .= " AND (
                    x.complaint_by LIKE '%$searchall%' OR
                    ms.fullname LIKE '%$searchall%' OR 
                    x.ticket_number LIKE '%$searchall%' OR
                    y.pname LIKE '%$searchall%' OR 
                    c.spname LIKE '%$searchall%' OR 
                    z.sname LIKE '$searchall' OR
                    b.cname LIKE '%$searchall%' 
                   
                )";
                 
    }
}

     //-status
    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

       $test = "SELECT 
    x.*,  
    a.cmplnt_assignedto,
    y.pname, 
    z.sname, 
    c.spname, 
    b.cname, 
    m.fullname AS complaint_by_name,
    GROUP_CONCAT(DISTINCT ms.fullname SEPARATOR ', ') AS assigned_to_names
FROM main_complaints x
LEFT JOIN prj_project y ON x.costcent = y.id
LEFT JOIN mstr_status z ON x.complaint_status = z.id
LEFT JOIN prj_subproject c ON x.sub_proj = c.id
LEFT JOIN main_complain_mstr b ON x.cid = b.id
LEFT JOIN mstr_emp m ON x.complaintby_id = m.id
LEFT JOIN main_complaints_assigned_to a ON x.ticket_number = a.ticket_number
LEFT JOIN mstr_emp ms ON a.cmplnt_assignedto = ms.id
WHERE x.status = '1' AND x.`complaint_status` IN (1,2,3,6) AND x.ticket_number IN ( SELECT ticket_number FROM main_complaints_assigned_to 
WHERE cmplnt_assignedto = '$sessionid') $wherecon
GROUP BY x.ticket_number $order_by";

    $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
    $result1 = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    $result = mysqli_query($con, $filter_query);
    $buffer_qry = mysqli_query($con, "SELECT buffer_days FROM main_replies_bufferday ORDER BY id DESC LIMIT 1");
                $buffer_row = mysqli_fetch_object($buffer_qry);
                $buffer_days = ($buffer_row && $buffer_row->buffer_days > 0) ? (int)$buffer_row->buffer_days : 0;
                
                $auto_due_date = date('Y-m-d', strtotime('+' . $buffer_days . ' days'));
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($result)) {
            $main_id = $fetchp->main_id;
            $ticket_number = $fetchp->ticket_number;
            $cmplnt_assignedto = $fetchp->assigned_to_names;
            $prj_nm = $fetchp->pname;
            $subprj_nm = $fetchp->spname;
            $complaint_by = $fetchp->complaint_by_name;
             $created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
            $cname = $fetchp->cname;
            $status = $fetchp->sname;
            // $created_on = $fetchp->created_on;
            // echo  $created_on;exit;
            
           $tktexist = mysqli_query($con, "SELECT ticket_number FROM main_sitereports WHERE ticket_number='$fetchp->ticket_number'");
           $cnttkt = mysqli_num_rows($tktexist);
           $delay_status = '';
           
           if ($cnttkt > 0) {
               $fthclsdt = mysqli_query($con, "SELECT created_on FROM main_sitereports WHERE ticket_number='$fetchp->ticket_number' AND complaint_status IN (1,2,3,6) ORDER BY created_on DESC");
               $getclsdt = mysqli_fetch_object($fthclsdt);
               $count = mysqli_num_rows($fthclsdt);
           
               if ($count >= 1) {
                   $close = date("Y-m-d", strtotime($fetchp->closedt));
                   $current = date("Y-m-d");
           
                   if ($current > $close) {
                       $diffcal = date_diff(date_create($current), date_create($close));
                       $differ = $diffcal->format("%a");
                       $delay_status = "<span style='color: #d61818; font-weight: bold;'>$differ Days (Delayed)</span>";
                   } else {
                       $delay_status = "<span style='color: #1eb575; font-weight: bold;'>On Time</span>";
                   }
               }
           } else {
               $clsdt = date("Y-m-d", strtotime($fetchp->closedt));
               $crntdt = date("Y-m-d");
           
               if ($crntdt > $clsdt) {
                   $dtdiff = date_diff(date_create($crntdt), date_create($clsdt));
                   $difference = $dtdiff->format("%a");
                   $delay_status = "<span style='color: #d61818; font-weight: bold;'>$difference Days (Delayed)</span>";
               } else {
                   $delay_status = "<span style='color: #1eb575; font-weight: bold;'>On Time</span>";
               }
           }
                $pfr_check = mysqli_query($con, "SELECT id, req_Due_dt FROM mstr_au_hi_pfr 
                                  WHERE request_noId = '" . $fetchp->id . "' 
                                  AND status = '0' LIMIT 1");
$pfr_exists    = ($pfr_check && mysqli_num_rows($pfr_check) > 0);
$pfr_data      = $pfr_exists ? mysqli_fetch_object($pfr_check) : null;

// Calculate DPR status for the badge shown in the listing
$dpr_badge = '';
if (!$pfr_exists) {
    // No master record — button disabled, no badge
    $reschedule_btn = '<span title="No complaint record found in master table"
                         style="display:inline-block; background:#f0f0f0; color:#999;
                                border:1px solid #ddd; border-radius:4px;
                                padding:3px 7px; font-size:11px; cursor:default;">
                         <i class="fa fa-ban"></i> No Record
                   </span>';
} else {
    $pfr_due       = $pfr_data->req_Due_dt;
    $today_dt      = date('Y-m-d');
    $diff_days     = (int)((strtotime($pfr_due) - strtotime($today_dt)) / 86400);

    if ($pfr_due <= $today_dt) {
        // DPR Blocked — due date is today or past
        $dpr_badge = '<span style="display:inline-block; background:#dc3545; color:#fff;
                           font-size:10px; font-weight:700; padding:2px 7px;
                           border-radius:12px; margin-left:5px; vertical-align:middle;">
                           <i class="fa fa-lock" style="font-size:9px;"></i> DPR Blocked
                      </span>';
        $reschedule_btn = '<button type="button" class="btn btn-xs btnReschedule"
                        style="background:#dc3545;color:#fff;border:none;font-weight:600;
                               padding:4px 8px;font-size:11px;"
                        data-id="' . $fetchp->id . '"
                        data-tkt="' . $fetchp->ticket_number . '"
                        data-closedt="' . date('d-m-Y', strtotime($fetchp->closedt)) . '"
                        data-bufferdays="' . $buffer_days . '"
                        data-autoduedt="' . $auto_due_date . '"
                        data-dprstate="blocked"
                        title="DPR Blocked — due date has passed">
                        <i class="fa fa-calendar"></i> Reschedule
                   </button>';
    } elseif ($diff_days > 15) {
        // Due date more than 15 days away
        $dpr_badge = '<span style="display:inline-block; background:#17a2b8; color:#fff;
                           font-size:10px; font-weight:700; padding:2px 7px;
                           border-radius:12px; margin-left:5px; vertical-align:middle;">
                           <i class="fa fa-clock-o" style="font-size:9px;"></i> ' . $diff_days . ' days left
                      </span>';
        $reschedule_btn = '<button type="button" class="btn btn-xs btnReschedule"
                        style="background:#17a2b8;color:#fff;border:none;font-weight:600;
                               padding:4px 8px;font-size:11px;"
                        data-id="' . $fetchp->id . '"
                        data-tkt="' . $fetchp->ticket_number . '"
                        data-closedt="' . date('d-m-Y', strtotime($fetchp->closedt)) . '"
                        data-bufferdays="' . $buffer_days . '"
                        data-autoduedt="' . $auto_due_date . '"
                        data-dprstate="future"
                        title="Due date is ' . $diff_days . ' days away">
                        <i class="fa fa-calendar"></i> Reschedule
                   </button>';
    } else {
        // Normal — within 15 days
       $reschedule_btn = '<button type="button" class="btn btn-xs btnReschedule"
                        style="background:#fd7e14;color:#fff;border:none;font-weight:600;
                               padding:4px 8px;font-size:11px;"
                        data-id="' . $fetchp->id . '"
                        data-tkt="' . $fetchp->ticket_number . '"
                        data-closedt="' . date('d-m-Y', strtotime($fetchp->closedt)) . '"
                        data-bufferdays="' . $buffer_days . '"
                        data-autoduedt="' . $auto_due_date . '"
                        data-dprstate="normal">
                        <i class="fa fa-calendar"></i> Reschedule
                   </button>';
    }
}

            $output .= '
                    <tr>
                        <td>' . $i . '</td>
                        <td>' . $complaint_by . '</td>
                        <td>' . $cmplnt_assignedto . '</td>
                        <td>' . $ticket_number . '</td>
                        <td>' . $prj_nm . '</td>
                        <td>' . $subprj_nm . '</td>
                        <td>' . $created_on . '</td>
                        <td>' . $cname . '</td>
                        <td><span style="color:red;">' . $status . '</span></td>
                        <td>' . $delay_status . '</td>
                        <td>
                            <a href="addsitereport.php?id=' . $fetchp->id . '&sub_proj=' . $fetchp->sub_proj . '" 
                               style="text-decoration:none;" class="btn btn-success btn-xs"><b>Add Work Report</b></a>
                               
                                 &nbsp;
                           ' . $reschedule_btn . '
                        </td>
                    </tr>';
            $i++;

            //  Add Track Section
            $output .= '
            <tr id="showtrack' . $fetchp->id . '" style="display:none;">
              <td colspan="12">
                 <table class="table table-striped" border="5" bordercolor="' . (
                    in_array($fetchp->complaint_status, [1, 2, 3]) ? '#009933' : ($fetchp->complaint_status == 6 ? '#cca300' : '#800000')
                        ) . '">
                <tr>
                    <th>SlNo</th>
                    <th>Report By</th>
                    <th>Work Update</th>
                    <th>Status</th>
                    <th>Reported Date</th>
                    <th><button id="ctrack' . $fetchp->id . '" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                </tr>';
$isReopen = false;

// Step 1: Check if 'Reopen' condition exists
$checkReopen = mysqli_query($con, "SELECT 1 
    FROM main_sitereports x
    INNER JOIN main_complaints z ON x.ticket_number = z.ticket_number
    WHERE x.complaint_id = " . $fetchp->id . " 
      AND x.status = '1'
      AND x.complaint_status = '5'
      AND z.complaint_status = '6'
    LIMIT 1");

if (mysqli_num_rows($checkReopen) > 0) {
    $isReopen = true;
}
// Step 2: Fetch all site report entries for this complaint in descending order of created date
$selqry = mysqli_query($con, "SELECT x.wrkdtls, x.created_on, x.empfname, y.sname, x.complaint_status
                              FROM main_sitereports x 
                              INNER JOIN mstr_status y ON x.complaint_status = y.id 
                              WHERE x.complaint_id = " . $fetchp->id . " AND x.status = '1'
                              ORDER BY x.complaint_status DESC, x.created_on DESC");

$k = 1;

while ($fchqry = mysqli_fetch_object($selqry)) {
    // Step 3: Adjust logic to add "Reopen" after "Completed"
    $status_label = $fchqry->sname;

    if ($isReopen && $fchqry->sname === 'Completed') {
        $status_label .= ' / Reopen';
    }

    $output .= '
    <tr>
        <td>' . $k . '</td>
        <td>' . htmlspecialchars($fchqry->empfname) . '</td>
        <td>' . nl2br(htmlspecialchars($fchqry->wrkdtls)) . '</td>
        <td>' . $status_label . '</td>
        <td>' . date('d-m-Y H:i:s A', strtotime($fchqry->created_on)) . '</td>
        <td>&nbsp;</td>
    </tr>';

    $k++;
}


            $output .= '
            </table>
        </td>
    </tr>';
            $output .= '
    <script>
    $(document).off("click", "[id^=track], [id^=ctrack]"); // optional: remove previous handlers to avoid duplicates
    
    $(document).on("click", "[id^=track]", function() {
        var id = $(this).attr("id").replace("track", "");
        $("#showtrack" + id).show();
    });
    
    $(document).on("click", "[id^=ctrack]", function() {
        var id = $(this).attr("id").replace("ctrack", "");
        $("#showtrack" + id).hide();
    });
    </script>';
            //  End Track Section
        }
    } else {
        $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
    }

    //echo $table_data;
    //echo $count_num ;
    //changes end here 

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
// ============================================================
// ACTION: reschedule_complaint
// ============================================================
if ($action == "reschedule_complaint") {
    $response    = array();
    $comp_id     = mysqli_real_escape_string($con, trim($_POST['comp_id']));
    $tkt_no      = mysqli_real_escape_string($con, trim($_POST['tkt_no']));
    $due_dt_raw  = trim($_POST['req_Due_dt']);
    $reason      = mysqli_real_escape_string($con, trim($_POST['reschedule_reason']));
    $update_by   = $_SESSION['ERP_SESS_ID'];
    $update_date = date('Y-m-d H:i:s');
    $ip_address  = $_SERVER['REMOTE_ADDR'];
    $status      = 1;

    // ---------- Validation ----------
    if (empty($due_dt_raw)) {
        echo json_encode(['status' => 'error', 'message' => 'Requested due date is required.']);
        exit;
    }
    if (empty($reason)) {
        echo json_encode(['status' => 'error', 'message' => 'Reschedule reason is required.']);
        exit;
    }
    if (strlen(trim($_POST['reschedule_reason'])) < 10) {
        echo json_encode(['status' => 'error', 'message' => 'Reason must be at least 10 characters.']);
        exit;
    }

    $req_Due_dt = mysqli_real_escape_string($con, date('Y-m-d', strtotime($due_dt_raw)));

    // ---------- STEP 1: GET mstr_au_hi_pfr record by request_noId = comp_id ----------
    $get_pfr = mysqli_query($con, "SELECT id, Reply_days 
                                   FROM mstr_au_hi_pfr 
                                   WHERE request_noId = '$comp_id' 
                                   AND status = '0' 
                                   LIMIT 1");

    if (!$get_pfr || mysqli_num_rows($get_pfr) == 0) {
        echo json_encode(['status' => 'error', 'message' => 'No matching record found in master table for this complaint.']);
        exit;
    }

    $pfr_row    = mysqli_fetch_object($get_pfr);
    $pfr_id     = $pfr_row->id;
    $reply_days = $pfr_row->Reply_days;

    // ---------- STEP 2: UPDATE req_Due_dt + LatestActionDt in mstr_au_hi_pfr ----------
    $upd = "UPDATE mstr_au_hi_pfr 
            SET req_Due_dt     = '$req_Due_dt',
                LatestActionDt = '$update_date'
            WHERE id = '$pfr_id'";

    if (!mysqli_query($con, $upd)) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update due date: ' . mysqli_error($con)]);
        exit;
    }

    // ---------- STEP 3: INSERT into mstr_au_hi_pfr_hist ----------
    $hist_descp = mysqli_real_escape_string($con,
        'Rescheduled - Due date updated to ' . date('d-m-Y', strtotime($req_Due_dt)) .
        '. Reason: ' . trim($_POST['reschedule_reason'])
    );

    $ins_hist = "INSERT INTO mstr_au_hi_pfr_hist 
                    (referance_id, createdBy, createdOn, req_Due_dt, Reply_days, descp, ip_address)
                 VALUES 
                    ('$pfr_id', '$update_by', '$update_date', '$req_Due_dt', '$reply_days', '$hist_descp', '$ip_address')";

    if (!mysqli_query($con, $ins_hist)) {
        echo json_encode([
            'status'  => 'warning',
            'message' => 'Due date updated but history log failed: ' . mysqli_error($con)
        ]);
        exit;
    }

    // ---------- STEP 4: INSERT into main_comp_reschedule ----------
    $ins_reschedule = "INSERT INTO main_comp_reschedule 
                            (comp_id, tkt_no, update_by, req_Due_dt, reschedule_reason, update_date, status)
                       VALUES 
                            ('$comp_id', '$tkt_no', '$update_by', '$req_Due_dt', '$reason', '$update_date', '$status')";

    mysqli_query($con, $ins_reschedule); // non-critical

    echo json_encode([
        'status'  => 'success',
        'message' => 'Reschedule submitted. Due date updated to ' . date('d-m-Y', strtotime($req_Due_dt)) . ' successfully.'
    ]);
    exit;
}
// ============================================================
// ACTION: get_reschedule_list
// ============================================================
if ($action == "get_reschedule_list") {
    $comp_id = mysqli_real_escape_string($con, trim($_POST['comp_id']));

    $qry = "SELECT 
                h.id,
                h.referance_id,
                h.req_Due_dt,
                h.Reply_days,
                h.descp,
                h.createdOn,
                h.ip_address,
                e.fullname AS created_by_name
            FROM mstr_au_hi_pfr_hist h
            LEFT JOIN mstr_emp e ON h.createdBy = e.id
            INNER JOIN mstr_au_hi_pfr p ON h.referance_id = p.id
            WHERE p.request_noId = '$comp_id'
            ORDER BY h.createdOn DESC";

    $res = mysqli_query($con, $qry);

    if ($res && mysqli_num_rows($res) > 0) {
        $rows = array();
        while ($row = mysqli_fetch_assoc($res)) {
            $rows[] = $row;
        }
        echo json_encode(['status' => 'success', 'data' => $rows]);
    } else {
        echo json_encode(['status' => 'empty', 'message' => 'No reschedule history found.']);
    }
    exit;
}