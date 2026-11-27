<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">CMC Project Billing</h2>
        </div>');
$mpdf->setFooter('{PAGENO}');

$action = $_REQUEST['action'];
if ($action == "project_billing") {
    $output = "";
    $output1 = "";
    $wherecon = "";
    $wherecon1 = "";

    $org = $_REQUEST['org'];
    $prj_id = $_REQUEST['p_id'];
    $subprj_id = $_REQUEST['sub_id'];
    $sts = $_REQUEST['sts'];
    $searchall = trim($_REQUEST['searchall']);

    if ($org != "") {
        $wherecon .= "AND o.organisation='$org' ";
    }
    if ($prj_id != "") {
        $wherecon .= "AND x.pname='$prj_id' ";
    } else if ($subprj_id != "") {
        $wherecon .= "AND y.spname='$subprj_id' ";
    } else {
        $wherecon .= "";
    }

    //- for all search
    if ($searchall != '') {
        $wherecon .= " AND (
                    o.organisation LIKE '%$searchall%' OR
                    x.pname LIKE '%$searchall%' OR 
                    y.spname LIKE '%$searchall%'
                )";
    }

?>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr>
                            <th>SlNO</th>
                            <th>Organisation</th>
                            <th>Project</th>
                            <th>Sub-Project</th>
                            <th>Unit-Total</th>
                            <th>UCBP</th>
                            <th>UCB</th>
                            <th>UPB</th>
                            <th>Amount</th>
                            <th>Mode</th>
                            <th>CMC Per</th>
                            <!-- <th>Issues</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            // SQL Query
                            $test = "SELECT x.*,x.id AS xid, y.*, y.id AS yid, o.* FROM prj_project x LEFT JOIN  prj_subproject y ON x.id = y.pid LEFT JOIN  `prj_organisation` o ON x.ptype_org = o.id WHERE x.ptype = 'EPC' AND x.status = '1'AND y.status = '1' $wherecon ORDER BY x.`id` ASC ";

                            $result = mysqli_query($con, $test);
                            if (!$result) {
                                die('SQL Error: ' . mysqli_error($con));
                            }

                            $slno  = 1;
                            if (mysqli_num_rows($result) > 0) {
                                while ($fetchp = mysqli_fetch_object($result)) {
                                    $xid = $fetchp->xid;
                                    $yid = $fetchp->yid;
                                    $org = $fetchp->organisation;
                                    // $created_byName = $fetchp->fullname;
                                    // $created_on = date('d-m-Y H:i:s', strtotime($fetchp->create_date));
                                    $prj_id = $fetchp->project_id;
                                    $subprj_id = $fetchp->subprj_id;
                                    $prj_nm = $fetchp->pname;
                                    $subprj_nm = $fetchp->spname;

                                    $unit = mysqli_query($con, "SELECT 
                                                x.*, 
                                                x.id AS xid, 
                                                y.*, 
                                                z.*, 
                                                z.id AS zid
                                            FROM 
                                                prj_order x
                                            LEFT JOIN 
                                                prj_order_details y ON x.unique_id = y.unique_id
                                            LEFT JOIN 
                                                prj_order_add z ON x.unique_id = z.unique_id
                                            WHERE 
                                                x.project_name = '$xid' 
                                                AND y.sp_name = '$yid'");
                                                
                                    if (mysqli_num_rows($unit) > 0) {
                                        $last_no = mysqli_query($con, "SELECT 
                                                x.*, 
                                                x.id AS xid,  
                                                y.*, 
                                                z.*, 
                                                z.id AS zid,
                                                SUM(z.qty) AS zqty
                                            FROM 
                                                prj_order x
                                            LEFT JOIN 
                                                prj_order_details y ON x.unique_id = y.unique_id
                                            LEFT JOIN 
                                                prj_order_add z ON x.unique_id = z.unique_id
                                            WHERE 
                                                x.project_name = '$xid' 
                                                AND y.sp_name = '$yid' ");

                                        $fetch_u = mysqli_fetch_object($last_no);
                                        $unit = $fetch_u->zqty;
                                    } else {
                                        $qty = mysqli_query($con, "SELECT *, id as zid, SUM(raise_unit) as untall FROM `main_prj_add` WHERE `project_id` = '$xid' AND `subprj_id` = '$yid'");
                                        if (mysqli_num_rows($qty) > 0) {
                                            $fetch_u = mysqli_fetch_object($qty);
                                            $unit = $fetch_u->untall;
                                            
                                        } else {
                                            $unit = 0;
                                        }
                                    }
                
                
                                    $prj_data = mysqli_query($con, "SELECT 
                                                        x.*, x.id AS xid, y.*, z.*, z.id AS zid 
                                                        FROM prj_order x
                                                        JOIN prj_order_details y ON x.unique_id = y.unique_id
                                                        JOIN prj_order_add z ON x.unique_id = z.unique_id
                                                        WHERE x.project_name = '$xid' 
                                                        AND y.sp_name = '$yid' ");

                                    if (mysqli_num_rows($prj_data) > 0) {
                                        $get_data = mysqli_query($con, "SELECT 
                                                    x.*, x.id AS xid, y.*, z.*, z.id AS zid 
                                                    FROM prj_order x
                                                    JOIN prj_order_details y ON x.unique_id = y.unique_id
                                                    JOIN prj_order_add z ON x.unique_id = z.unique_id
                                                    WHERE x.project_name = '$xid' 
                                                    AND y.sp_name = '$yid' ");
                                        $check = '1';
                                    } else {
                                        $get_data = mysqli_query($con, "SELECT * 
                                                            FROM main_prj_add 
                                                            WHERE project_id = '$xid' 
                                                            AND subprj_id = '$yid' 
                                                            AND status = '1'
                                                        ");
                                        $check = '2';
                                    }

                
                                    $ucbp_total = 0;
                                    $UCB = 0;
                                    $pend_count = 0;
                                    $amount_total = 0;
                                    $mode = '';
                                    $cmc_per = '';

                                    if (mysqli_num_rows($get_data) > 0) {
                                        $a = 1;
                                        while ($fetch_detail = mysqli_fetch_object($get_data)) {
                                            $qty =  $fetch_detail->qty;

                                            $last = mysqli_query($con, "SELECT y.date, z.completion_date
                                                                            FROM main_prj x
                                                                            JOIN main_prj_details y ON x.id = y.p_id
                                                                            JOIN main_valuation_add z ON z.project_id = x.project AND z.subproject_id = x.sub_project
                                                                            WHERE x.project = '$xid'
                                                                            AND x.sub_project = '$yid'
                                                                            AND y.habitat = '$fetch_detail->habitatname'
                                                                            AND x.status = '1'
                                                                            ORDER BY y.id DESC
                                                                            LIMIT 1 ");

                                            if (mysqli_num_rows($last) > 0) {
                                                $fetch_last = mysqli_fetch_object($last);
                                                $last_date = $fetch_last->date;
                                            } else {
                                                $last_i = mysqli_query($con, "SELECT x.start_date, y.completion_date
                                                            FROM main_prj_add x
                                                            JOIN main_valuation_add y 
                                                            ON x.project_id = y.project_id 
                                                            AND x.subprj_id = y.subproject_id
                                                            WHERE x.project_id = '$xid'
                                                            AND x.subprj_id = '$yid'
                                                            AND x.habitatname = '$fetch_detail->habitatname'
                                                            ORDER BY x.id DESC
                                                            LIMIT 1");
                                                if (mysqli_num_rows($last_i) > 0) {
                                                    $fetch_last = mysqli_fetch_object($last_i);
                                                    $last_date = $fetch_last->start_date;
                                                }
                                            }
                                            
                                            $mode_alt = mysqli_query($con, "SELECT mode, cmc_per FROM main_valuation_add WHERE `project_id`='$xid' AND `subproject_id` = '$yid' AND status = '1'");
                                            if (mysqli_num_rows($mode_alt) > 0) {
                                                $fetch_mode = mysqli_fetch_object($mode_alt);

                                                if ($fetch_mode->mode == 'Monthly') {
                                                    $time_period = 1;
                                                } else if ($fetch_mode->mode == 'Quarterly') {
                                                    $time_period = 3;
                                                } else if ($fetch_mode->mode == 'Half Yearly') {
                                                    $time_period = 6;
                                                } else if ($fetch_mode->mode == 'Yearly') {
                                                    $time_period = 12;
                                                }
                                                
                                                $duration = $fetch_mode->cmc_per;
                                                $date = new DateTime($last_date);
                                                $date->modify('+' . $duration . ' Year');
                                                $last_dur = $date->format('Y-m-d');
                                                $today_date = date('Y-m-d');
                                                
                                                if ($today_date < $last_dur) {
                                                    if ($fetch_mode->mode == 'Monthly') {
                                                        $count = ($duration * 12) / 1;
                                                    } else if ($fetch_mode->mode == 'Quarterly') {
                                                        $count = ($duration * 12) / 3;
                                                    } else if ($fetch_mode->mode == 'Half Yearly') {
                                                        $count = ($duration * 12) / 6;
                                                    } else if ($fetch_mode->mode == 'Yearly') {
                                                        $count = ($duration * 12) / 12;
                                                    }

                                                    for ($j = 0; $j < $count; $j++) {
                                                        $date = new DateTime($last_date);
                                                        $date->modify('+' . $time_period . ' month');
                                                        $last_date = $date->format('Y-m-d');
                                                        $arr[] = $last_date;
                                                    }
                                                    $count_all = count($arr);
                                                    $arr_normal[] = $count_all;
                                                    $today_date = date('Y-m-d');
                                                }
                                            } else {
                                                $last_dur = '0000-00-00';
                                                $arr[] = 0;
                                                $count_all = 0;
                                                $arr_normal[] = 0;
                                                $today_date = date('Y-m-d');
                                            }

                                            $newNumbers = array_filter(
                                                $arr,
                                                function ($value) use ($today_date) {
                                                    return ($value <= $today_date);
                                                }
                                            );

                                            if (!empty($newNumbers)) {
                                                $count = count($newNumbers);
                                            } else {
                                                $count = 0;
                                            }
                                            
                                            if ($count != 0) {
                                                $arr_period[] = $count;
                                            } else {
                                                $arr_period[] = 0;
                                            }
                                            
                                            $ucpb = $count * $qty;

                                            unset($arr);
                                            unset($newNumbers);
                                            $arr_total[] = $ucpb;
                                        }

                                        if (!empty($arr_total)) {
                                            $ucbp_total = array_sum($arr_total);
                                        } else {
                                            $ucbp_total = 0;
                                        }
                                        $a++;
                                    }

                                    if (mysqli_num_rows($get_data) > 0) {
                                        $converted = mysqli_query($con, "SELECT SUM(`conversion`) as sum_convert FROM `main_bill_conversion` WHERE `project_id` = '$xid' AND `subprj_id`= '$yid' AND status = '1'");

                                        if (mysqli_num_rows($converted) > 0) {
                                            $total_convert = mysqli_fetch_object($converted);
                                            $UCB = $total_convert->sum_convert ? $total_convert->sum_convert : 0;
                                        } else {
                                            $UCB = 0;
                                        }
                                    }

                                    if (mysqli_num_rows($get_data) > 0) {
                                        $pend_count = $ucbp_total - $UCB;
                                    }

                                    if (mysqli_num_rows($get_data) > 0) {
                                        if (empty($arr_normal) || empty($arr_total)) {
                                            $amount_total = "0";
                                        } else {
                                            $amount1 = mysqli_query($con, "SELECT unit_value FROM main_valuation_add WHERE `project_id`='$xid' AND `subproject_id` = '$yid'");

                                            if (mysqli_num_rows($amount1) > 0) {
                                                $fetch_amount = mysqli_fetch_object($amount1);
                                                $total_val = count($arr_normal);

                                                for ($k = 0; $k < $total_val; $k++) {
                                                    $arr_normal_val = array_values($arr_normal)[$k];
                                                    $val = $fetch_amount->unit_value;
                                                    $amount_per = $val / $arr_normal_val;
                                                    $amount_total = $amount_per * $pend_count;
                                                }
                                                $amount_total = number_format($amount_total, 2);
                                            } else {
                                                $amount_total = "0";
                                            }
                                        }
                                    }
                                    
                                    $mode_altss = mysqli_query($con, "SELECT mode, cmc_per FROM main_valuation_add WHERE `project_id`='$xid' AND `subproject_id` = '$yid' AND status = '1' GROUP BY subproject_id");

                                    if (mysqli_num_rows($mode_altss) > 0) {
                                        $fetch_modess = mysqli_fetch_object($mode_altss);
                                        $mode = $fetch_modess->mode;

                                        if (!empty($fetch_modess->cmc_per)) {
                                            $cmc_per = $fetch_modess->cmc_per . ' years';
                                        } else {
                                            $cmc_per = '';
                                        }
                                    }

                                    ?>
                                        <tr>
                                            <td><?php echo $slno++; ?></td>
                                            <td><?php echo $org; ?></td>
                                            <td><?php echo $prj_nm; ?></td>
                                            <td><?php echo $subprj_nm; ?></td>
                                            <td><?php echo $unit; ?></td>
                                            <td><?php echo $ucbp_total; ?></td>
                                            <td><?php echo $UCB; ?></td>
                                            <td><?php echo $pend_count; ?></td>
                                            <td><?php echo $amount_total; ?></td>
                                            <td><?php echo $mode; ?></td>
                                            <td><?php echo $cmc_per; ?></td>

                                        </tr>
                                    <?php
                                    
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
    $mpdf->Output('cmc_project_billing.pdf', 'D');
}
?>