<?php
// ob_start();
// require_once('../auth.php');
// require_once('../config.php');
// include_once('../approvalmatrixfunction.php');
// include_once("../mpdf/mpdf/vendor/autoload.php");

// $mpdf = new \Mpdf\Mpdf([
//     'mode' => 'c',
//     'format' => 'A4',
//     'default_font_size' => 11,
//     'default_font' => 'Calibri',
//     'margin_left' => 10,
//     'margin_right' => 10,
//     'margin_top' => 10,
//     'margin_bottom' => 10,
//     'margin_header' => 5,
//     'margin_footer' => 5,
//     'orientation' => 'P'
// ]);
// $mpdf->SetHTMLHeader('
//         <div style="text-align: center; font-weight: 600;">
//             <h2 colspan="16" align="center">Manage Address Approval Request </h2>
//         </div>');
// $mpdf->setFooter('{PAGENO}');
 
$action = $_REQUEST['action'];
if ($action == "manage_address_approval") {
    $output = "";
//   x 
    $from_dt = $_REQUEST['from_dt'];
    $to_dt = $_REQUEST['to_dt'];
    $searchall = trim($_REQUEST['searchall']);
    $state = trim($_REQUEST['state']);
    $tab_listdata = $_REQUEST['tab_listdata'];
    $gst = $_REQUEST['gst'];
    $sid = $_REQUEST['sid'];
    $did = $_REQUEST['did'];
    $org_id = $_REQUEST['org_id'];
    $addrss_type = $_REQUEST['addrss_type'];
    $page_name = $_REQUEST['page_name'];
    $created_by = $_REQUEST['created_by'];
    $menuid = $_REQUEST['menuid'];
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $unique_id = $_REQUEST['unique_id'];

    $wherecon = "";
    $sts = $_REQUEST['sts'];

    // if ($page_name == "manage_address_user") {
    //     // For manage_address_user → filter only by sessionid
    //     $wherecon = "WHERE x.status >= '1' AND x.created_by = '$sessionid' ";
    // } else {
    //     // For other pages → allow created_by filter
    //     $wherecon = "WHERE x.status >= '1' ";
    //     if ($created_by !== "") {
    //         $wherecon .= "AND x.created_by = '$created_by' ";
    //     }
    // }
    // if($page_name=="manage_address_all") {
    //     $wherecon = "WHERE x.status >= '1'";
    // }



    if ($gst !== "") {
        $wherecon .= "AND x.gst_no = '$gst'";
    }

    if ($sid !== "") {
        $wherecon .= "AND x.sid = '$sid'";
    }

    if ($did !== "") {
        $wherecon .= "AND x.did = '$did'";
    }
    if ($unique_id !== "") {
        $wherecon .= "AND x.unique_id = '$unique_id'";
    }

    if ($org_id !== "") {
        $wherecon .= "AND x.org_id = '$org_id'";
    }

    if ($addrss_type !== "") {
        $wherecon .= "AND x.addrss_type = '$addrss_type'";
    }
    // echo $created_by;
    // exit;


    if ($sts !== "") {
        // Use same logic as tab_listdata for mapping
        if ($sts == "0") { // Pending
            $wherecon .= " AND x.final_approval IN ('0','2') ";
        } else if ($sts == "1") { // Approved
            $wherecon .= " AND x.final_approval = '1' ";
        } else if ($sts == "3") { // Recheck
            $wherecon .= " AND x.final_approval = '3' ";
        } else if ($sts == "4") { // Hold
            $wherecon .= " AND x.final_approval = '4' ";
        } else if ($sts == "6") { // Rejected
            $wherecon .= " AND x.final_approval = '6' ";
        }
    }


    if (!empty($from_dt)) {
        $fdt = date('Y-m-d', strtotime($from_dt));
        // If to_dt is empty, use today's date as default
        $tdt = !empty($to_dt) ? date('Y-m-d', strtotime($to_dt)) : date('Y-m-d');
        $wherecon .= " AND DATE(x.created_on) BETWEEN '$fdt' AND '$tdt'";
    }


    // $wherecon1 = "";
    // if ($tab_listdata == "approval_tab") {
    //     $wherecon1 .= " AND x.final_approval = '1' ";
    // } else if ($tab_listdata == "pending_tab") {
    //     $wherecon1 .= " AND x.final_approval IN ('0','2') ";
    // } else if ($tab_listdata == "recheck_tab") {
    //     $wherecon1 .= " AND x.final_approval = '3' ";
    // } else if ($tab_listdata == "reject_tab") {
    //     $wherecon1 .= " AND x.final_approval = '6' ";
    // } else if ($tab_listdata == "hold_tab") {
    //     $wherecon1 .= " AND x.final_approval = '4' ";
    // } else {
    //     // No additional filter for other tabs
    //     $wherecon1 .= "";
    // }
    // $wherecon .= $wherecon1;


    if (!empty($searchall)) {
        $searchall = trim($searchall);
        $is_date = false;

        $formats = [
            'd-m-Y H:i', // e.g., "21-01-2024 17:00"
            'd-m-Y',
            'd/m/Y',
            'Y-m-d',
            'Y/m/d',
            'd/m/Y H:i',
            'Y-m-d H:i',
            'Y/m/d H:i:s'
        ];

        foreach ($formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date && $date->format($format) === $searchall) {
                $likeDate = $date->format('Y-m-d');
                $wherecon .= " AND (x.created_on LIKE '%$likeDate%')";
                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $safeSearch = mysqli_real_escape_string($con, $searchall);
            $wherecon .= " AND (
            x.created_on LIKE '%$safeSearch%' OR
            x.addrss_type LIKE '%$safeSearch%' OR
            x.gst_no LIKE '%$safeSearch%' OR
            x.unique_id LIKE '%$safeSearch%' OR
            y.sname LIKE '%$safeSearch%' OR
            z.distname LIKE '%$safeSearch%' OR
            a.organisation LIKE '%$safeSearch%'
            )";
        }
    }

    //-status
    if ($tab_listdata == "recheck_tab") {
        $wherecon1 .= " AND x.`final_approval` ='3' AND x.`approved_by`='$sessionid' ";
    } else if ($tab_listdata == "hold_tab") {
        $wherecon1 .= " AND x.`final_approval` ='4' AND x.`approved_by`='$sessionid' ";
    } else {
        $wherecon1 .= " AND x.`final_approval` IN ('0','2') ";
    }

    ?>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr>
                            <th>SL. NO</th>
                            <th>CREATED ON</th>
                            <th>REQUEST NO</th>
                            <th>CREATED BY</th>
                            <th>ORGANISATION</th>
                            <th>ADDRESS TYPE</th>
                            <th>STATE NAME</th>
                            <th>DIST NAME</th>
                            <th>GST NO.</th>
                            <th>STATUS</th>
                            <th>PENDING WITH</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        
                        // SQL Query
                          $test = "SELECT 
                                x.*, 
                                y.`sname`, 
                                z.`distname`, 
                                a.`organisation`,
                                b.`fullname` AS fullname
                            FROM `pur_address` x
                            JOIN `prj_state` y ON x.`sid` = y.`id`
                            JOIN `mstr_emp` b ON x.`created_by` = b.`id`
                            JOIN `prj_district` z ON x.`did` = z.`id`
                            JOIN `prj_organisation` a ON x.`org_id` = a.`id`
                            $wherecon $wherecon1 ORDER BY x.`id` DESC"; 

echo "<pre>$test</pre>";

var_dump($con);
var_dump($result);

if ($result === false) {
    echo mysqli_errno($con) . " - " . mysqli_error($con);
} else {
    echo "Rows: " . mysqli_num_rows($result);
}
                        $result = mysqli_query($con, $test);
                        var_dumb($result);
                        exit;
                        if (!$result) {
                            die('SQL Error: ' . mysqli_error($con));
                        }
                        // echo "dd";
                        // exit;
                        $i = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $main_id = $row['id'];
                                $approve_status = $row['final_approval'];
                                $stage_no = $row['approval_stage'];
                                $created_on = $row['created_on'];
                                $created_by = $row['created_by'];
                                $fullname = $row['fullname'];
                                $organisation = $row['organisation'];
                                $addrss_type = $row['addrss_type'];
                                $sname = $row['sname'];
                                $distname = $row['distname'];
                                $gst_no = $row['gst_no'];
                                $unique_id = $row['unique_id'];

                                $stat = '';
                                $labelcolor = '';
                                $style = '';
                                $data = '';

                                $histrytable = "pur_address_approval_history"; //- history table 
                                $history_fornid = "rel_id";
                                //$maintbl_id = $main_id; // - main table id
                                $histry_apvlid = "approve_by"; //= history table approve_status by id
                                $histry_act_status = 'status'; //= history table where approve_status status store
                                $histry_remrk = "remark"; //history table 
                                $stagenocol = "apvl_stage"; //- history table stage no
                                $request_amount = "";
                                $main_id_name = 'id';
                                $org = $row['org_id'];
                                $prj_id = "";
                                $subprj_id = "";

                                $deptid = getdeptid($con, $created_by);
                                $table = "pur_address";//details table name
  
  $statuscol ="final_approval";// approved by column name in approval details table
  $stagecol = "approval_stage";
        $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                
                $group_id = getDbResult($con,'group_id' , $histrytable, $where);
                
                echo $approve_status;
                exit;
                                if ($approve_status == '0' || $approve_status == '2') {

                                    $data = payliststatuswith(
                                        $con,
                                        $menuid,
                                        $stage_no,
                                        $approve_status,
                                        $prj_id,
                                        $subprj_id,
                                        $deptid,
                                        $request_amount,
                                        $created_by,
                                        $histrytable,
                                        $history_fornid,
                                        $histry_apvlid,
                                        $histry_act_status,
                                        $main_id_name,
                                        $main_id,
                                        $stagenocol,
                                        $org,'group_id', $group_id,$table,$statuscol,$stagecol
                                    );
                                    // echo $data;
                                    // exit;
                                    $labelcolor = 'style="color:#cf8e09';
                                    $style = 'class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;"';
                                } else {
                                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                                    // print_r($data);exit;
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
                                
                                echo "<pre>";
print_r([
    'menuid'            => $menuid,
    'stage_no'          => $stage_no,
    'approve_status'    => $approve_status,
    'prj_id'            => $prj_id,
    'subprj_id'         => $subprj_id,
    'deptid'            => $deptid,
    'request_amount'    => $request_amount,
    'created_by'        => $created_by,
    'histrytable'       => $histrytable,
    'history_fornid'    => $history_fornid,
    'main_id'           => $main_id,
    'histry_act_status' => $histry_act_status,
    'stagenocol'        => $stagenocol,
    'histry_apvlid'     => $histry_apvlid,
    'org'               => $org,
    'group_id'          => $group_id
]);
echo "</pre>";
exit;


                                $approver = getapprover($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $main_id, $histry_act_status, $stagenocol, $histry_apvlid, $org, 'group_id', $group_id);
                                

                                $approvers_array = explode(',', $approver);
                                // print_r($approvers_array); 
                    
                                if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") {
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><?php echo $unique_id; ?></td>
                                        <td><?php echo $fullname; ?></td>
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $addrss_type; ?></td>
                                        <td><?php echo $sname; ?></td>
                                        <td><?php echo $distname; ?></td>
                                        <td><?php echo $gst_no; ?></td>
                                        <td><?php echo $stat; ?></td>
                                        <td><?php echo $data; ?></td>
                                    </tr>
                                    <?php
                                } else {
                                    if (in_array($sessionid, $approvers_array)) {
                                        ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo $created_on; ?></td>
                                            <td><?php echo $unique_id; ?></td>
                                            <td><?php echo $fullname; ?></td>
                                            <td><?php echo $organisation; ?></td>
                                            <td><?php echo $addrss_type; ?></td>
                                            <td><?php echo $sname; ?></td>
                                            <td><?php echo $distname; ?></td>
                                            <td><?php echo $gst_no; ?></td>
                                            <td><?php echo $stat; ?></td>
                                            <td><?php echo $data; ?></td>
                                        </tr>
                                        <?php
                                    }
                                }
                            }
                        } else {
                            echo '<tr><td colspan="16"><center>No Record Found</center></td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php
    // $html = ob_get_contents();
    // ob_end_clean();
    // $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
    // $stylesheet = '<style>
    //         table {
    //             border-collapse: collapse;
    //             width: 100%;
    //         }
    //         th, td {
    //             border: 1px solid black;

    //             text-align: left;
    //         }
    //         th {
    //             background-color: #bce8f1;
    //         }

    //     </style>';

    // $mpdf->WriteHTML($stylesheet, 1);

    // $mpdf->WriteHTML($html, 2);

    // $mpdf->Output('Manage_Address_Approval_Report' . '.pdf', 'D');
}
?>