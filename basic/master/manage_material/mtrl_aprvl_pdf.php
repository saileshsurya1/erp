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
                <div style="text-align: center;">
                    <h2 colspan="16" align="center" style="font-size: 14px;"> Material Approval List </h2>
                </div>');
    $mpdf->setFooter('{PAGENO}');
    $action = $_REQUEST['action'];
    if ($action == "mtrl_aprvl") {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $menuid = $_REQUEST['menuid'];
        $mtrl_id = $_REQUEST['mtrl'];
        $un_id = $_REQUEST['uid'];
        $hsn_cd = $_REQUEST['hsn_cd'];
        $vendor = $_REQUEST['vendor'];
        $uom = $_REQUEST['uom'];
        $createby = $_REQUEST['createby'];
        $from_dt = $_REQUEST['from_dt'];
        $to_dt = $_REQUEST['to_dt'];
        $sts = $_REQUEST['sts'];
        $searchall = trim($_REQUEST['searchall']);
        $tab_listdata =  $_REQUEST['tab_listdata'];

        // Construct WHERE clause
        $wherecon = "";
        $wherecon1 = "";

        if ($mtrl_id != "") {
            $wherecon .= "AND x.id='$mtrl_id' ";
        }
        if ($un_id != "") {
            $wherecon .= "AND x.id='$un_id' ";
        }
        if ($uom != "") {
            $wherecon .= "AND x.uom='$uom' ";
        }
        if ($hsn_cd != "") {
            $wherecon .= "AND x.hsn_code='$hsn_cd' ";
        }
        if ($vendor != "") {
            $wherecon .= "AND x.lpv='$vendor' ";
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
                                    OR date(x.lpd) = '" . $searchall1 . "'
                                )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                        x.unique_id LIKE '%$searchall%' OR 
                        x.material_name LIKE '%$searchall%' OR 
                        x.uom LIKE '%$searchall%' OR 
                        x.hsn_code LIKE '%$searchall%' OR 
                        x.lpv LIKE '%$searchall%' OR
                        x.lpp LIKE '%$searchall%' OR
                        x.code LIKE '%$searchall%' OR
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
                                    <th>Material Name</th>
                                    <th>MID</th>
                                    <th>UOM</th>
                                    <th>HSN Code</th>
                                    <th>Last Purchase Price</th>
                                    <th>Last Purchase Date</th>
                                    <th>Last Purchase Vendor Name</th>
                                    <th>Code</th>
                                    <th>Created By</th>
                                    <th>Creation On</th>
                                    <th>Status</th>
                                    <th>Pending With</th>
                                    <th>Stage remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $test = "SELECT x.id,x.unique_id,x.org_id,x.prj_id,x.sprj_id,x.material_name,x.uom,x.hsn_code,x.lpp,x.lpd,x.lpv,x.created_on,x.created_by,x.status,x.approval_by,x.stage_no,x.code,x.subcategory_id,m.fullname FROM prj_material x LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE m.status = '1' $wherecon1 $wherecon ORDER BY x.id DESC";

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
                                            $mtrlnm = $fetch->material_name;
                                            $uom = $fetch->uom;
                                            $hsn = $fetch->hsn_code;
                                            $lp_price = $fetch->lpp;
                                            $lp_vnd = $fetch->lpv;
                                            $get_code = $fetch->code;
                                            $get_sub = $fetch->subcategory_id;
                                            $created_by = $fetch->created_by;
                                            $created_bynm = getAllemployeedetails($con, $created_by);
                                            $lp_dt = $fetch->lpd ? date('d-m-Y', strtotime($fetch->lpd)) : '';
                                            $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
                                            $approve_status = $fetch->status;
                                            $stage_no = $fetch->stage_no;

                                            $histrytable = "prj_material_message_history"; //- history table 
                                            $history_fornid = "meterial_id";
                                            $histry_apvlid = "message_by"; //= history table approve_status by id
                                            $histry_act_status = 'approve_status'; //= history table where approve_status status store
                                            $histry_remrk = "remark"; //history table 
                                            $stagenocol = "stage"; //- history table stage no
                                            $request_amount = "";
                                            $main_id_name = 'id';
                                            $group_id_name = "group_id";
                                            $maintable = "prj_material";
                                            $maintable_status = "status";
                                            $maintable_stage = "stage_no";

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
                                                        <td><?php echo $mtrlnm; ?></td>
                                                        <td><?php echo $unq_id; ?></td>
                                                        <td><?php echo $uom; ?></td>
                                                        <td><?php echo $hsn; ?></td>
                                                        <td><?php echo $lp_price; ?></td>
                                                        <td><?php echo $lp_dt; ?></td>
                                                        <td><?php echo $lp_vnd; ?></td>
                                                        <td><?php echo $get_code; ?></td>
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
                                                            <td><?php echo $mtrlnm; ?></td>
                                                            <td><?php echo $unq_id; ?></td>
                                                            <td><?php echo $uom; ?></td>
                                                            <td><?php echo $hsn; ?></td>
                                                            <td><?php echo $lp_price; ?></td>
                                                            <td><?php echo $lp_dt; ?></td>
                                                            <td><?php echo $lp_vnd; ?></td>
                                                            <td><?php echo $get_code; ?></td>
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
        $mpdf->Output('mtrl approval List.pdf', 'D');
    }
?>