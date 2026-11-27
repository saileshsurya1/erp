<?php
    ob_start();
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');
    include_once("../../mpdf/mpdf/vendor/autoload.php");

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
                <h2 colspan="16" align="center" style="font-size: 14px;"> Sub BMS Request List</h2>
            </div>');
    $mpdf->setFooter('{PAGENO}');

    $action = $_REQUEST['action'];
    if ($action == "sbms_req") {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $menuid = $_REQUEST['menuid'];
        $req_id = $_REQUEST['req'];
        $org_id = $_REQUEST['org'];
        $prj_id = $_REQUEST['project'];
        $sprj_id = $_REQUEST['subproject'];
        $createby = $_REQUEST['createby'];
        $from_dt = $_REQUEST['from_dt'];
        $to_dt = $_REQUEST['to_dt'];
        $sts = $_REQUEST['sts'];
        $searchall = trim($_REQUEST['searchall']);
        $tab_listdata =  $_REQUEST['tab_listdata'];

        if($req_id !=""){
            $wherecon .= "AND x.id='$req_id'";
        }
        if ($org_id != "") {
            $wherecon .= "AND x.org_id='$org_id' ";
        }
        if ($prj_id != "") {
            $wherecon .= "AND x.project_id='$prj_id' ";
        }
        if ($sprj_id != "") {
            $wherecon .= "AND x.sproject_id='$sprj_id' ";
        }
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.sub_sec_stage_approve IN ('0','2')";
            }else{
                $wherecon .= " AND x.sub_sec_stage_approve='".$sts."'";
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
                        p.pname LIKE '%$searchall%' OR 
                        sp.spname LIKE '%$searchall%' OR 
                        o.organisation LIKE '%$searchall%' OR
                        x.req_no LIKE '%$searchall%' OR
                        m.fullname LIKE '%$searchall%'
                           
                    )";
            }
        }

        //-status
        if ($tab_listdata == "approval_tab") {
            $wherecon1 .= " AND x.sub_sec_stage_approve = '1' AND x.created_by = '$sessionid'";
        } else if ($tab_listdata == "pending_tab") {
            $wherecon1 .= " AND x.sub_sec_stage_approve IN ('0','2') AND x.created_by = '$sessionid'";
        } else if ($tab_listdata == "recheck_tab") {
            $wherecon1 .= " AND x.sub_sec_stage_approve = '3' AND x.created_by = '$sessionid'";
        } else if ($tab_listdata == "reject_tab") {
            $wherecon1 .= " AND x.sub_sec_stage_approve = '6' AND x.created_by = '$sessionid'";
        } else if ($tab_listdata == "hold_tab") {
            $wherecon1 .= " AND x.sub_sec_stage_approve = '4' AND x.created_by = '$sessionid'";
        } else {
            $wherecon1 .= " AND x.created_by = '$sessionid'";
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
                                    <th>Request No</th>
                                    <th>Organisation Name</th>  
                                    <th>Project Name</th>
                                    <th>Subproject Name</th>
                                    <th>Created By</th>
                                    <th>Creation On</th>
                                    <th>Status</th>
                                    <th>Pending With</th>
                                    <th>Stage remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $test = "SELECT x.*,p.pname,sp.spname,o.organisation FROM prj_manpower_tow x LEFT JOIN prj_project p ON p.id = x.project_id LEFT JOIN prj_subproject sp ON sp.id = x.sproject_id LEFT JOIN prj_organisation o ON o.id = x.org_id LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE p.`ptype` IN ('EPC', 'Corporate', 'RESCO','Powerplant') AND x.status = '1' AND x.sec_stage_approve='1' $wherecon1 $wherecon ORDER BY x.id DESC"; 

                                    $result = mysqli_query($con,$test);
                                    if (!$result) {
                                        die('SQL Error: ' . mysqli_error($con));
                                    }
                                    $i = 1;
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($fetch = mysqli_fetch_object($result)) {
                                            $main_id = $fetch->id;
                                            $req_no = $fetch->req_no;
                                            $org_nm = $fetch->organisation;
                                            $prj_nm = $fetch->pname;
                                            $sprj_nm = $fetch->spname;
                                            $org_id = $fetch->org_id;
                                            $prj_id = $fetch ->project_id;
                                            $sprj_id = $fetch ->sproject_id;
                                            $created_by = $fetch->created_by;
                                            $created_bynm = getAllemployeedetails($con, $created_by);
                                            $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
                                            $approve_status = $fetch->sub_sec_stage_approve;
                                            $stage_no = $fetch->sub_stage_no;

                                            $sql_fetchs = mysqli_query($con, "SELECT *  FROM `prj_sub_bms`WHERE project_id = '$prj_id' AND sproject_id IN ('$sprj_id')");
                                            $count = mysqli_num_rows($sql_fetchs);
                                            

                                            $stat = '';
                                            $stg_cl = '';
                                            $skip_paylist = false; // Flag to skip payliststatuswith for Not Initiated

                                            if($approve_status == '0' && $count != 0){
                                                if($fetch->suply_cost=='No'){
                                                    $sqlsupply = mysqli_query($con,"SELECT count(`main_bms_id`) as tot_supply FROM `prj_sub_bms` WHERE `project_id`='$prj_id' AND  `sproject_id` IN ('$sprj_id') AND `bms_type`='Supply'");
                                                    $get_tot_sup = mysqli_fetch_object($sqlsupply);
                                                    $totalsupply = $get_tot_sup->tot_supply;

                                                    $sqlwork= mysqli_query($con,"SELECT count(`main_bms_id`) as tot_work FROM `prj_sub_bms` WHERE `project_id`='$prj_id' AND  `sproject_id` IN ('$sprj_id') AND `bms_type`='Work'");
                                                    $get_tot_work = mysqli_fetch_object($sqlwork);
                                                    $totalwork = $get_tot_work->tot_work;

                                                    if($totalsupply != $totalwork){
                                                        $stat = 'Incomplete';
                                                        $stg_cl = 'color:#dc3545';
                                                    } else {
                                                        $stat = 'Pending';
                                                        $stg_cl = 'color:#cf8e09';
                                                    }
                                                } else {
                                                    $stat = 'Pending';
                                                    $stg_cl = 'color:#cf8e09';
                                                }
                                            } elseif($approve_status == '0' && $count == 0){
                                                $stat = 'Not Initiated';
                                                $stg_cl = 'color: #134ea7';
                                                $skip_paylist = true; // Mark to skip payliststatuswith
                                            }
                                            

                                            $histrytable = "prj_subbms_aprrove"; //- history table 
                                            $history_fornid = "prjmp_id";
                                            $histry_apvlid = "approve_by"; //= history table approve_status by id
                                            $histry_act_status = 'status'; //= history table where approve_status status store
                                            $histry_remrk = "remark"; //history table 
                                            $stagenocol = "stage"; //- history table stage no
                                            $request_amount = "";
                                            $main_id_name = 'id';
                                            $group_id_name = "group_id";
                                            $maintable = "prj_manpower_tow";
                                            $maintable_status = "sub_sec_stage_approve";
                                            $maintable_stage = "sub_stage_no"; // main table stage

                                            $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                                            $group_id = getDbResult($con, 'group_id', $histrytable, $where);
                                            $hist_status = getDbResult($con, $histry_act_status, $histrytable, $where);

                                            $deptid = getdeptid($con, $created_by);
                                            if ($approve_status == '0' || $approve_status == '2') {
                                                if($skip_paylist) {
                                                    // For Not Initiated, just set the data directly
                                                    $data = $stat;
                                                } else {
                                                    $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id,$sprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol,$org_id,$group_id_name,$group_id, $maintable, $maintable_status, $maintable_stage);
                                                }
                                                
                                            } else {
                                                $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                                                
                                            }

                                            if ($approve_status == '0') {
                                                if($skip_paylist) {
                                                    $stat = 'Not Initiated';
                                                } else {
                                                    $stat = 'Request Raised';
                                                }
                                            } else {
                                                $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                                            }
                                            $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $request_amount);

                                            ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $req_no; ?></td>
                                                    <td><?php echo $org_nm; ?></td>
                                                    <td><?php echo $prj_nm; ?></td>
                                                    <td><?php echo $sprj_nm; ?></td>
                                                    <td><?php echo $created_bynm; ?></td>
                                                    <td><?php echo $created_on; ?></td>
                                                    <td><?php echo $stat; ?></td>
                                                    <td><?php echo $data; ?></td>
                                                    <td><?php echo $parallel_stageremark; ?></td>
                                                </tr>
                                            <?php
                                            $i++;
                                        }
                                    }else {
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
        $mpdf->Output('subbms_req_list.pdf', 'D');
    }
?>