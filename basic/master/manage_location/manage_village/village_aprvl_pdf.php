<?php
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    include_once("../../../mpdf/mpdf/vendor/autoload.php");

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'c', 
        'format' => 'A4', // Note: Make sure your layout targeting '7' uses a valid string format like 'A4'
        'default_font_size' => 15, 
        'default_font' => 'Arial',
        'margin_left' => 15, 
        'margin_right' => 15, 
        'margin_top' => 16, 
        'margin_bottom' => 16, 
        'margin_header' => 9, 
        'margin_footer' => 9, 
        'orientation' => 'P'
    ]);
    $mpdf->SetHTMLHeader('
                <div style="text-align: center; ">
                    <h2 colspan="16" align="center" style="font-size: 14px;">Approval Village List </h2>
                </div>');
    $mpdf->setFooter('{PAGENO}');
    $action = $_REQUEST['action'];
    if ($action == "vlg_aprvl") {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $menuid = $_REQUEST['menuid'];
        $state = $_REQUEST['state'];
        $dist = $_REQUEST['dist'];
        $block = $_REQUEST['block'];
        $gp = $_REQUEST['gp'];
        $vlg = $_REQUEST['vlg'];
        $un_id = $_REQUEST['uid'];
        $createby = $_REQUEST['createby'];
        $from_dt = $_REQUEST['from_dt'];
        $to_dt = $_REQUEST['to_dt'];
        $sts = $_REQUEST['sts'];
        $searchall = trim($_REQUEST['searchall']);
        $tab_listdata =  $_REQUEST['tab_listdata'];

        // Construct WHERE clause
        $wherecon = "";
        $wherecon1 = "";

        if ($state != "") {
            $wherecon .= "AND x.sid='$state' ";
        }
        if ($dist != "") {
            $wherecon .= "AND x.did='$dist' ";
        }
        if ($block != "") {
            $wherecon .= "AND x.bid='$block' ";
        }
        if ($gp != "") {
            $wherecon .= "AND x.gid='$gp' ";
        }
        if ($vlg != "") {
            $wherecon .= "AND x.id='$vlg' ";
        }
        if ($un_id != "") {
            $wherecon .= "AND x.id='$un_id' ";
        }
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.status IN ('0','2')";
            }else{
                $wherecon .= " AND x.status='".$sts."'";
            }       
        }
        if ($createby != "") {
            $wherecon .= "AND x.created_by='$createby' ";
        }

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
                    $wherecon .= " AND (
                                    date(x.created_on) = '" . $searchall1 . "' 
                                )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                        x.unique_id LIKE '%$searchall%' OR 
                        x.villagename LIKE '%$searchall%' OR 
                        g.gpname LIKE '%$searchall%' OR  
                        b.blockname LIKE '%$searchall%' OR
                        y.sname LIKE '%$searchall%' OR 
                        z.distname LIKE '%$searchall%' OR
                        m.fullname LIKE '%$searchall%' 
                           
                    )";
            }
        }


        //-status
        if ($tab_listdata == "recheck_tab") {
            $wherecon1 .= " AND x.`status` ='3' AND x.`approval_by`='$sessionid' ";
        } else if ($tab_listdata == "hold_tab") {

            $wherecon1 .= " AND x.`status` ='4' AND x.`approval_by`='$sessionid' ";
        } else {
            $wherecon1 .= " AND x.`status` IN ('0','2') ";
        }
        ?>
            <div id="page_print">
                <div id="print_header"></div>
                <div id="print_body">
                    <div class="full_page">
                        <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                            <thead>
                                <tr>
                                    <th>Sl.NO</th>   
                                    <th>State Name</th>
                                    <th>District Name</th>
                                    <th>Block Name</th>
                                    <th>Gramapanchayat Name</th>
                                    <th>Village Name</th>
                                    <th>Unique Id</th>
                                    <th>Created By</th>
                                    <th>Creation On</th>
                                    <th>Status</th>
                                    <th>Pending With</th>
                                    <th>Stage remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $test = "SELECT x.id,x.unique_id,x.org_id,x.prj_id,x.sprj_id,x.sid,x.did,x.bid,x.villagename,g.gpname,b.blockname,x.created_on,x.created_by,x.status,x.approval_by,x.stage_no,y.sname,z.distname,m.fullname FROM prj_village x INNER JOIN prj_gpanchayat g ON g.id = x.gid INNER JOIN  prj_block b ON b.id = x.bid INNER JOIN prj_state y ON y.id = x.sid INNER JOIN prj_district z ON z.id = x.did LEFT JOIN mstr_emp m ON x.created_by = m.id  WHERE x.status != '10' $wherecon1 $wherecon ORDER BY x.id DESC";

                                    $result = mysqli_query($con, $test);
                                    if (!$result) {
                                        die('SQL Error: ' . mysqli_error($con));
                                    }

                                    $i = 1;
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($fetch = mysqli_fetch_object($result)) {
                                            $main_id = $fetch->id;
                                            $unq_id = $fetch->unique_id;
                                            $org_id = $fetch->org_id;
                                            $prj_id = $fetch->prj_id;
                                            $sprj_id = $fetch->sprj_id;
                                            $st_nm = $fetch->sname;
                                            $dist_nm = $fetch->distname;
                                            $blk_nm = $fetch->blockname;
                                            $gp_nm = $fetch->gpname;
                                            $vlg_nm = $fetch->villagename;
                                            $created_by = $fetch->created_by;
                                            $created_bynm = getAllemployeedetails($con, $created_by);
                                            $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
                                            $approve_status = $fetch->status;
                                            $stage_no = $fetch->stage_no;

                                            $histrytable = "prj_village_history_details"; //- history table 
                                            $history_fornid = "parent_id";
                                            $histry_apvlid = "created_by"; //= history table approve_status by id
                                            $histry_act_status = 'approve_status'; //= history table where approve_status status store
                                            $histry_remrk = "remark"; //history table 
                                            $stagenocol = "stage_no"; //- history table stage no
                                            $request_amount = "";
                                            $main_id_name = 'id';
                                            $group_id_name = "group_id";
                                            $maintable = "prj_village";
                                            $maintable_status = "status";
                                            $maintable_stage = "stage_no"; // main table stage

                                            $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                                            $group_id = getDbResult($con, 'group_id', $histrytable, $where);

                                            $deptid = getdeptid($con, $created_by);
                                            if ($approve_status == '0' || $approve_status == '2') {
                                                $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id,$sprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol,$org_id,$group_id_name,$group_id, $maintable, $maintable_status, $maintable_stage);
                                                
                                            } else {
                                                $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                                                
                                            }

                                            if ($approve_status == '0') {
                                                $stat = 'Request Raised';
                                            } else {
                                                $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                                            }
                                            $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $request_amount);

                                            $approver_dtls = checkbutton($con, $menuid, $stage_no, $approve_status, $prj_id,$sprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol,$org_id,$group_id_name,$group_id);
                                            $approvers_array = explode(",", $approver_dtls);

                                            if ($tab_listdata == "hold_tab" || $tab_listdata == "recheck_tab") {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $i++; ?></td>
                                                        <td><?php echo $st_nm; ?></td>
                                                        <td><?php echo $dist_nm; ?></td>
                                                        <td><?php echo $blk_nm; ?></td>
                                                        <td><?php echo $gp_nm; ?></td>
                                                        <td><?php echo $vlg_nm; ?></td>
                                                        <td><?php echo $unq_id; ?></td>
                                                        <td><?php echo $created_bynm; ?></td>
                                                        <td><?php echo $created_on; ?></td>
                                                        <td><?php echo $stat; ?></td>
                                                        <td><?php echo $data; ?></td>
                                                        <td><?php echo $parallel_stageremark; ?></td>

                                                    </tr>
                                                <?php
                                            } else{
                                                if (in_array($sessionid, $approvers_array)) {
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $i++; ?></td>
                                                            <td><?php echo $st_nm; ?></td>
                                                            <td><?php echo $dist_nm; ?></td>
                                                            <td><?php echo $blk_nm; ?></td>
                                                            <td><?php echo $gp_nm; ?></td>
                                                            <td><?php echo $vlg_nm; ?></td>
                                                            <td><?php echo $unq_id; ?></td>
                                                            <td><?php echo $created_bynm; ?></td>
                                                            <td><?php echo $created_on; ?></td>
                                                            <td><?php echo $stat; ?></td>
                                                            <td><?php echo $data; ?></td>
                                                            <td><?php echo $parallel_stageremark; ?></td>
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
        $html = ob_get_contents();
        ob_end_clean();
        $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
        $stylesheet = '<style>
            table {
                border-collapse: collapse;
                width: 100%;
                font-family: Arial;
            }
            th, td {
                border: 1px solid black;
                text-align: left;
                font-size: 11px;
                padding: 4px;
            }
            th {
                background-color: #bce8f1;
            }
        </style>';

        $mpdf->WriteHTML($stylesheet, 1);

        $mpdf->WriteHTML($html, 2);
        $mpdf->Output('village_approval_list.pdf', 'D');
    }
?>