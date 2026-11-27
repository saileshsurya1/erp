<?php
    ob_start();
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');
    include_once("../../mpdf/mpdf/mpdf.php");

    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
                <div style="text-align: center; font-weight: 600;">
                    <h2 colspan="16" align="center">CMC Project approval list </h2>
                </div>');
    $mpdf->setFooter('{PAGENO}');
    $action = $_REQUEST['action'];
    if ($action == "apprv_cmcprj") {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $menuid = $_REQUEST['menuid'];
        $org = $_REQUEST['org'];
        $prj = $_REQUEST['prj'];
        $sprj = $_REQUEST['sprj'];
        $state = $_REQUEST['state'];
        // $dist = $_REQUEST['dist'];
        // $block = $_REQUEST['block'];
        // $gp = $_REQUEST['gp'];
        // $village = $_REQUEST['village'];
        $createby = $_REQUEST['createby'];
        $from_dt = $_REQUEST['from_dt'];
        $to_dt = $_REQUEST['to_dt'];
        $sts = $_REQUEST['sts'];
        $searchall = trim($_REQUEST['searchall']);
        $tab_listdata =  $_REQUEST['tab_listdata'];

        // Construct WHERE clause
        $wherecon = "";
        $wherecon1 = "";

        if ($org != "") {
            $wherecon .= "AND x.organisation='$org' ";
        }
        if ($prj != "") {
            $wherecon .= "AND x.project_id='$prj' ";
        }
        if ($sprj != "") {
            $wherecon .= "AND x.subprj_id='$sprj' ";
        }
        if ($state != "") {
            $wherecon .= "AND x.sid='$state' ";
        }
        // if ($dist != "") {
        //     $wherecon .= "AND x.did='$dist' ";
        // }
        // if ($block != "") {
        //     $wherecon .= "AND x.bid='$block' ";
        // }
        // if ($gp != "") {
        //     $wherecon .= "AND x.gid='$gp' ";
        // }
        // if ($village != "") {
        //     $wherecon .= "AND x.vid='$village' ";
        // }
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.apval_status IN ('0','2')";
            }else{
                $wherecon .= " AND x.apval_status='".$sts."'";
            }       
        }
        if ($createby != "") {
            $wherecon .= "AND x.create_by='$createby' ";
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
                    $wherecon .= " AND (
                                    date(x.present_date) = '" . $searchall1 . "' 
                                    OR date(x.start_date) = '" . $searchall1 . "'
                                )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                        o.organisation LIKE '%$searchall%' OR
                        p.pname LIKE '%$searchall%' OR
                        sp.spname LIKE '%$searchall%' OR
                        ps.sname LIKE '%$searchall%' OR 
                        -- d.distname LIKE '%$searchall%' OR
                        -- b.blockname LIKE '%$searchall%' OR
                        -- g.gpname LIKE '%$searchall%' OR
                        -- v.villagename LIKE '%$searchall%' OR
                        -- x.habitatname LIKE '%$searchall%' OR
                        -- x.qty LIKE '%$searchall%' OR
                        m.fullname LIKE '%$searchall%'   
                    )";
            }
        }


        //-status
        if ($tab_listdata == "recheck_tab") {
            $wherecon1 .= " AND x.`apval_status` ='3' AND x.`approval_by`='$sessionid' ";
        } else if ($tab_listdata == "hold_tab") {

            $wherecon1 .= " AND x.`apval_status` ='4' AND x.`approval_by`='$sessionid' ";
        } else {
            $wherecon1 .= " AND x.`apval_status` IN ('0','2') ";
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
                                    <th>Organisation Name</th>
                                    <th>Project Name</th>
                                    <th>Subproject Name</th>
                                    <th>State Name</th>
                                    <!-- <th>District Name</th>
                                    <th>Block Name</th>
                                    <th>GP Name</th>
                                    <th>Village Name</th>
                                    <th>Habitat Name</th> -->
                                    <th>Quantity </th>
                                    <th>Start Date</th>
                                    <th>Created By</th>
                                    <th>Created On</th>
                                    <th>Status</th>
                                    <th>Pending With</th>
                                    <th>Stage Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $test = "SELECT x.id,x.organisation,x.project_id,x.subprj_id,x.sid,SUM(y.qty) AS total_qty,x.start_date,x.present_date,x.create_by,x.approval_by,x.apval_status,x.apval_stage,p.pname,sp.spname,o.organisation AS org_nm,ps.sname FROM main_cmc_prj x LEFT JOIN main_prj_add y ON y.cmprj_id = x.id  LEFT JOIN prj_organisation o ON o.id = x.organisation LEFT JOIN prj_project p ON p.id = x.project_id LEFT JOIN prj_subproject sp ON sp.id = x.subprj_id LEFT JOIN prj_state ps ON ps.id = x.sid  LEFT JOIN mstr_emp m ON x.create_by = m.id WHERE x.status = '1' AND m.status = '1' $wherecon1 $wherecon GROUP BY x.id ORDER BY x.id DESC";

                                    $result = mysqli_query($con, $test);
                                    if (!$result) {
                                        die('SQL Error: ' . mysqli_error($con));
                                    }

                                    $i = 1;
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($fetch = mysqli_fetch_object($result)) {
                                            $main_id = $fetch->id;
                                            $orgn_id = $fetch->organisation;
                                            $proj_id = $fetch->project_id;
                                            $sproj_id = $fetch->subprj_id;
                                            $org_nm = $fetch->org_nm;
                                            $prj_nm = $fetch->pname;
                                            $sprj_nm = $fetch->spname;
                                            $state_nm = $fetch->sname;
                                            // $dist_nm = $fetch->distname;
                                            // $blk_nm = $fetch->blockname;
                                            // $gp_nm = $fetch->gpname;
                                            // $vill_nm = $fetch->villagename;
                                            // $habit_nm = $fetch->habitatname;
                                            $qty = $fetch->total_qty;
                                            $created_by = $fetch->create_by;
                                            $created_bynm = getAllemployeedetails($con, $created_by);
                                            $created_on = date('d-m-Y H:i:s ', strtotime($fetch->present_date));
                                            $start_dt = date('d-m-Y ', strtotime($fetch->start_date));
                                            $approved_by = $fetch->approval_by;
                                            $approve_status = $fetch->apval_status;
                                            $stage_no = $fetch->apval_stage;

                                            $histrytable = "main_cmc_approval"; //- history table 
                                            $history_fornid = "prjm_id";
                                            $histry_apvlid = "approve_by"; //= history table approve_status by id
                                            $histry_act_status = 'status'; //= history table where approve_status status store
                                            $histry_remrk = "remarks"; //history table 
                                            $stagenocol = "stage_no"; //- history table stage no
                                            $request_amount = "";
                                            $main_id_name = 'id';
                                            $group_id_name = "group_id";
                                            $maintable = "main_cmc_prj";
                                            $maintable_status = "apval_status";
                                            $maintable_stage = "apval_stage";

                                            $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                                            $group_id = getDbResult($con, 'group_id', $histrytable, $where);

                                            $deptid = getdeptid($con, $created_by);
                                            if ($approve_status == '0' || $approve_status == '2') {
                                                $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $proj_id,$sproj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol,$orgn_id,$group_id_name,$group_id, $maintable, $maintable_status, $maintable_stage);
                                                
                                            } else {
                                                $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                                                
                                            }

                                            if ($approve_status == '0') {
                                                $stat = 'Request Raised';
                                            } else {
                                                $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                                            }
                                            $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $request_amount);

                                            $approver_dtls = checkbutton($con, $menuid, $stage_no, $approve_status, $proj_id,$sproj_id, $deptid, $request_amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol,$orgn_id,$group_id_name,$group_id);
                                            $approvers_array = explode(",", $approver_dtls);

                                            if ($tab_listdata == "hold_tab") {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $i++; ?></td>
                                                        <td><?php echo $org_nm; ?></td>
                                                        <td><?php echo $prj_nm; ?></td>
                                                        <td><?php echo $sprj_nm; ?></td>
                                                        <td><?php echo $state_nm; ?></td>
                                                        <!-- <td><?php echo $dist_nm; ?></td>
                                                        <td><?php echo $blk_nm; ?></td>
                                                        <td><?php echo $gp_nm; ?></td>
                                                        <td><?php echo $vill_nm; ?></td>
                                                        <td><?php echo $habit_nm; ?></td> -->
                                                        <td><?php echo $qty; ?></td>
                                                        <td><?php echo $start_dt; ?></td>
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
                                                            <td><?php echo $org_nm; ?></td>
                                                            <td><?php echo $prj_nm; ?></td>
                                                            <td><?php echo $sprj_nm; ?></td>
                                                            <td><?php echo $state_nm; ?></td>
                                                            <!-- <td><?php echo $dist_nm; ?></td>
                                                            <td><?php echo $blk_nm; ?></td>
                                                            <td><?php echo $gp_nm; ?></td>
                                                            <td><?php echo $vill_nm; ?></td>
                                                            <td><?php echo $habit_nm; ?></td> -->
                                                            <td><?php echo $qty; ?></td>
                                                            <td><?php echo $start_dt; ?></td>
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
                    }
                    th, td {
                        border: 1px solid black;

                        text-align: left;
                    }
                    th {
                        background-color: #bce8f1;
                    }

                </style>';

        $mpdf->WriteHTML($stylesheet, 1);

        $mpdf->WriteHTML($html, 2);
        $mpdf->Output('cmc project approval.pdf', 'D');
    }
?>