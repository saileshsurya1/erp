<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">CMC Billing Conversion</h2>
        </div>');
$mpdf->setFooter('{PAGENO}');
$action = $_REQUEST['action'];
if ($action == "conversion_billing") {
    $output = "";
    $output1 = "";
    $wherecon = "";

    $p_id = $_REQUEST['p_id'];
    $s_id = $_REQUEST['s_id'];
    $dist_name = $_REQUEST['district_name'];
    $block_id = $_REQUEST['block_id'];
    $gp_id = $_REQUEST['gp_id'];
    $vlg_id = $_REQUEST['vlg_id'];
    $habitat_name = $_REQUEST['habitat_name'];
    $searchall = trim($_REQUEST['searchall']);

    $wherecon = "";
    $wherecon_fallback = "";

    // DISTRICT
    if ($dist_name != "") {
        $wherecon .= " AND d.distname = '$dist_name' ";
        $wherecon_fallback .= " AND d.distname = '$dist_name' ";
    }

    // BLOCK
    if ($block_id != "") {
        $wherecon .= " AND b.blockname = '$block_id' ";
        $wherecon_fallback .= " AND b.blockname = '$block_id' ";
    }

    // GP
    if ($gp_id != "") {
        $wherecon .= " AND g.gpname = '$gp_id' ";
        $wherecon_fallback .= " AND g.gpname = '$gp_id' ";
    }

    // VILLAGE
    if ($vlg_id != "") {
        $wherecon .= " AND v.villagename = '$vlg_id' ";
        $wherecon_fallback .= " AND v.villagename = '$vlg_id' ";
    }

    // HABITAT NAME
    if ($habitat_name != "") {
        $wherecon .= " AND z.habitatname = '$habitat_name' ";
        $wherecon_fallback .= " AND y.habitatname = '$habitat_name' ";
    }

    // SEARCH ALL
    if ($searchall != '') {
        $search_like = " AND (
        d.distname LIKE '%$searchall%' OR
        b.blockname LIKE '%$searchall%' OR
        g.gpname LIKE '%$searchall%' OR
        v.villagename LIKE '%$searchall%' OR
        z.habitatname LIKE '%$searchall%'
    )";

        $search_like_fallback = " AND (
        d.distname LIKE '%$searchall%' OR
        b.blockname LIKE '%$searchall%' OR
        g.gpname LIKE '%$searchall%' OR
        v.villagename LIKE '%$searchall%' OR
        y.habitatname LIKE '%$searchall%'
    )";

        $wherecon .= $search_like;
        $wherecon_fallback .= $search_like_fallback;
    }

    // Initialize totals
    $total_period = 0;
    $total_ucbp = 0;
    $total_ucp = 0;
    $total_upb = 0;
    $total_amount = 0.00;

?>

    <div class="form-row">
        <div class="col-lg-12">
            <div class="col-lg-3">
                <label for='Project'><b>Project :</b></label>
                <?php
                $prj_name = mysqli_query($con, "SELECT * FROM `prj_project` WHERE id = '$p_id'");
                $f_prj_name = mysqli_fetch_object($prj_name);
                echo "<b>" . $f_prj_name->pname . "</b>";
                ?>
            </div>

            <div class="col-lg-3">
                <label for='Subproject'><b>Sub-project :</b></label>
                <?php
                $sub_prj_name = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE id = '$s_id'");
                $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                echo "<b>" . $f_subprj_name->spname . "</b>";
                ?>
            </div>
        </div>
        
        <div class="col-lg-12">
            <div class="col-lg-3">
                <label for='CMCper'><b>CMC per :</b></label>
                <?php
                $fetch = mysqli_query($con, "SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'");
                if (mysqli_num_rows($fetch) > 0) {
                    $fetch_per = mysqli_fetch_object($fetch);
                    echo "<b>" . $fetch_per->cmc_per . "</b>";
                }
                ?>
            </div>

            <div class="col-lg-3">
                <label for='Mode'><b>Mode :</b></label>
                <?php
                $fetch = mysqli_query($con, "SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'");
                if (mysqli_num_rows($fetch) > 0) {
                    $fetch_per = mysqli_fetch_object($fetch);
                    echo "<b>" . $fetch_per->mode . "</b>";
                }
                ?>
            </div>
        </div>
        
        <!-- TOTALS SECTION -->
        <div class="col-lg-12" style="margin-top: 20px; margin-bottom: 20px; padding: 10px; border: 1px solid #ccc; background-color: #f9f9f9;">
            
            <div class="col-lg-3">
                <label for="No_period"><b>No.Of Period :</b></label> 
                <b><span id="pdf_no_period"><?php echo $total_period; ?></span></b>
            </div>

            <div class="col-lg-3">
                <label for="total_ucbp"><b>Total UCBP :</b></label> 
                <b><span id="pdf_total_ucbp"><?php echo $total_ucbp; ?></span></b>
            </div>

            <div class="col-lg-3">
                <label for="total_ucp"><b>Total UCB :</b></label> 
                <b><span id="pdf_total_ucp"><?php echo $total_ucp; ?></span></b>
            </div>

            <div class="col-lg-3">
                <label for="total_ubp"><b>Total UPB :</b></label> 
                <b><span id="pdf_total_ubp"><?php echo $total_upb; ?></span></b>
            </div>

            <div class="col-lg-3" style="margin-top: 10px;">
                <label for="total_amount"><b>Total Amount :</b></label> 
                <b><span id="pdf_total_amount"><?php echo number_format($total_amount, 2); ?></span></b>
            </div>
        </div>
    </div>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <!-- Data Table -->
                <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr>
                            <th>SlNO</th>
                            <th>Dist</th>
                            <th>Block</th>
                            <th>GP</th>
                            <th>Vill</th>
                            <th>Habitat</th>
                            <th>Unit</th>
                            <th>Comp Dt</th>
                            <th>Comp Period</th>
                            <th>UCBP</th>
                            <th>UCB</th>
                            <th>UPB</th>
                            <th>Amount</th>
                            <th>Issue</th>
                            <th>Pending From</th>
                            <th>Due Date</th>
                            <th>Next Date</th>
                            <th>Lb Date</th>
                            <th>Approve</th>
                            <th>Issue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // SQL Query
                        $test_query = "SELECT 
                            x.project_name,x.unique_id, 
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
                            x.project_name = '$p_id' 
                            AND y.sp_name = '$s_id' ";

                        $result1 = mysqli_query($con, $test_query);
                        if (mysqli_num_rows($result1) > 0) {
                            $query = "SELECT 
                                x.project_name,x.unique_id, x.id AS xid, 
                                y.*, 
                                z.*, z.habitatname,
                                z.id AS zid,   
                                d.distname, 
                                b.blockname, 
                                g.gpname, 
                                v.villagename 
                            FROM 
                                prj_order x
                            LEFT JOIN 
                                prj_order_details y ON x.unique_id = y.unique_id
                            LEFT JOIN 
                                prj_order_add z ON x.unique_id = z.unique_id
                            LEFT JOIN 
                                prj_district d ON z.did = d.id
                            LEFT JOIN 
                                prj_block b ON z.bid = b.id
                            LEFT JOIN 
                                prj_gpanchayat g ON z.gid = g.id
                            LEFT JOIN 
                                prj_village v ON z.vid = v.id
                            WHERE 
                                x.project_name = '$p_id' 
                                AND y.sp_name = '$s_id' 
                                AND x.status = '1' $wherecon ORDER BY x.id ASC";
                        } else {
                            $query = "SELECT 
                                y.*,
                                d.distname, 
                                b.blockname, 
                                g.gpname, 
                                v.villagename
                            FROM 
                                main_prj_add y
                            INNER JOIN 
                                prj_district d ON y.did = d.id
                            INNER JOIN 
                                prj_block b ON y.bid = b.id
                            INNER JOIN 
                                prj_gpanchayat g ON y.gid = g.id
                            INNER JOIN 
                                prj_village v ON y.vid = v.id
                            WHERE  
                                y.project_id = '$p_id' 
                                AND y.subprj_id = '$s_id' 
                                AND y.status = '1' $wherecon_fallback ORDER BY y.`id` ASC";
                        }

                        $result = mysqli_query($con, $query);
                        if (!$result) {
                            die('SQL Error: ' . mysqli_error($con));
                        }
                        
                        $j = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($fetch = mysqli_fetch_object($result)) {
                                $distname = $fetch->distname;
                                $blockname = $fetch->blockname;
                                $gpname = $fetch->gpname;
                                $villagename = $fetch->villagename;
                                $habitatname = $fetch->habitatname;
                                $qty = $fetch->qty;

                                // Initialize variables for this iteration
                                $last_dt = '0000-00-00';
                                $last_date = '0000-00-00';
                                $count_all = 0;
                                $count = 0;
                                $UCBP = 0;
                                $UCP = 0;
                                $pend_count = 0;
                                $amount_total = 0;
                                $status = '';
                                $arr = array();
                                $newNumbers = array();
                                $duration = 0;
                                $last_dur = '0000-00-00';

                                $last = mysqli_query($con, "SELECT z.omdate 
                                                    FROM main_prj x
                                                    JOIN main_prj_details y ON x.id = y.p_id
                                                    JOIN main_accept z ON z.p_id = x.project AND z.s_id = x.sub_project
                                                    WHERE 
                                                        x.project = '$p_id' 
                                                        AND x.sub_project = '$s_id'
                                                        AND z.habitat = '$habitatname'
                                                        AND x.status = '1'
                                                        AND z.omdate != '0000-00-00'
                                                    ORDER BY y.id DESC 
                                                    LIMIT 1 ");

                                if (mysqli_num_rows($last) > 0) {
                                    $fetch_last = mysqli_fetch_object($last);
                                    $last_date = $fetch_last->omdate;
                                    $last_dt = $fetch_last->omdate;
                                } else {
                                    $last_i = mysqli_query($con, "SELECT y.omdate
                                                                            FROM main_prj_add x
                                                                            JOIN main_accept y ON x.project_id = y.p_id AND x.subprj_id = y.s_id
                                                                            WHERE 
                                                                                x.project_id = '$p_id' 
                                                                                AND x.subprj_id = '$s_id'
                                                                                AND y.habitat = '$habitatname'
                                                                                AND y.omdate != '0000-00-00'
                                                                            ORDER BY y.id DESC
                                                                            LIMIT 1 ");

                                    if (mysqli_num_rows($last_i) > 0) {
                                        $fetch_last = mysqli_fetch_object($last_i);
                                        $last_date = $fetch_last->omdate;
                                        $last_dt = $fetch_last->omdate;
                                    } else {
                                        $last_dt = '0000-00-00';
                                    }
                                }

                                // Calculate periods only if we have a valid last_dt
                                if ($last_dt != '0000-00-00') {
                                    $mode_alt = mysqli_query($con, "SELECT mode, cmc_per FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id' AND status = '1'");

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

                                        if ($fetch_mode->mode == 'Monthly') {
                                            $count_all = ($duration * 12) / 1;
                                        } else if ($fetch_mode->mode == 'Quarterly') {
                                            $count_all = ($duration * 12) / 3;
                                        } else if ($fetch_mode->mode == 'Half Yearly') {
                                            $count_all = ($duration * 12) / 6;
                                        } else if ($fetch_mode->mode == 'Yearly') {
                                            $count_all = ($duration * 12) / 12;
                                        }

                                        // Build the array of period dates
                                        $temp_date = $last_date;
                                        for ($i = 0; $i < $count_all; $i++) {
                                            $date = new DateTime($temp_date);
                                            $date->modify('+' . $time_period . ' month');
                                            $temp_date = $date->format('Y-m-d');
                                            $arr[] = $temp_date;
                                        }

                                        $today_date = date('Y-m-d');
                                    } else {
                                        $last_dur = '0000-00-00';
                                        $arr[] = 0;
                                        $count_all = 0;
                                        $today_date = date('Y-m-d');
                                    }

                                    // Filter periods that are already past
                                    $newNumbers = array_filter($arr, function ($value) use ($today_date) {
                                        return ($value <= $today_date);
                                    });

                                    if (!empty($newNumbers)) {
                                        $count = count($newNumbers);
                                    } else {
                                        $count = 0;
                                    }
                                }

                                // Calculate UCBP
                                if ($last_dt != '0000-00-00') {
                                    if (empty($newNumbers)) {
                                        $UCBP = 0;
                                    } else {
                                        $UCBP = $fetch->qty * $count;
                                    }
                                }

                                // Calculate UCP (converted units)
                                $converted = mysqli_query($con, "SELECT sum(`conversion`) as sum_convert FROM `main_bill_conversion` WHERE `project_id` = '$p_id' AND `subprj_id`= '$s_id' AND `habitatname` = '$habitatname' AND status = '1'");

                                if (mysqli_num_rows($converted) > 0) {
                                    $total_convert = mysqli_fetch_object($converted);
                                    $UCP = $total_convert->sum_convert ? $total_convert->sum_convert : 0;
                                } else {
                                    $UCP = 0;
                                }

                                // Calculate pending count
                                if ($last_dt != '0000-00-00') {
                                    $pend_count = $UCBP - $UCP;
                                }

                                // Calculate amount
                                if ($last_dt != '0000-00-00') {
                                    $amount1 = mysqli_query($con, "SELECT unit_value FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'");

                                    if (mysqli_num_rows($amount1) > 0) {
                                        $fetch_amount = mysqli_fetch_object($amount1);
                                        $val = $fetch_amount->unit_value;
                                        if ($count_all > 0) {
                                            $amount_per = $val / $count_all;
                                            $amount_total = $amount_per * $pend_count;
                                            $amount_total = number_format($amount_total, 2);
                                        } else {
                                            $amount_total = 0;
                                        }
                                    } else {
                                        $amount_total = 0;
                                    }
                                }

                                // Get complaint status
                                $resultss = mysqli_query($con, "SELECT x.*, COUNT(z.sname) FROM `main_complaints` x, `mstr_status` z WHERE x.`costcent`= '$p_id' AND x.`sub_proj`='$s_id' AND x.`hid`='$habitatname' AND x.`complaint_status`= z.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");

                                $status = '';
                                while ($fetchaa = mysqli_fetch_object($resultss)) {
                                    if ($fetchaa->complaint_status == 1 || $fetchaa->complaint_status == 3 || $fetchaa->complaint_status == 7 || $fetchaa->complaint_status == 6) {
                                        $status = "<h5><span class='label label-default'>Yes</span></h5>";
                                    }

                                    if ($fetchaa->complaint_status == 2 || $fetchaa->complaint_status == 4 || $fetchaa->complaint_status == 5 || $fetchaa->complaint_status == 8) {
                                        $status = "<h5><span class='label label-info'>No</span></h5>";
                                    }
                                }

                                // Calculate pending from date
                                $pend_from = '';
                                if ($last_dt != '0000-00-00') {
                                    if (!empty($arr) && array_values($arr)[0] == '0' && !empty($newNumbers) && array_values($newNumbers)[0] == '0') {
                                        $pend_from = '0000-00-00';
                                    } else {
                                        $previos = mysqli_query($con, "SELECT period_date, unit, SUM(conversion) FROM main_bill_conversion WHERE project_id = '$p_id' AND subprj_id= '$s_id' AND habitatname = '$habitatname' AND status = '1' GROUP BY period_date HAVING SUM(conversion) IN (SELECT unit FROM main_bill_conversion WHERE project_id = '$p_id' AND subprj_id= '$s_id' AND habitatname = '$habitatname' AND status = '1' GROUP BY period_date)");

                                        if (mysqli_num_rows($previos) > 0) {
                                            $comp_date = array();
                                            while ($fetch_date = mysqli_fetch_object($previos)) {
                                                $comp_date[] = $fetch_date->period_date;
                                            }

                                            $pend_arr = array_diff($newNumbers, $comp_date);

                                            if (empty($pend_arr)) {
                                                $pend_from = "completed";
                                            } else {
                                                $pend_from = array_values($pend_arr)[0];
                                            }
                                        } else {
                                            if (!empty($newNumbers)) {
                                                $pend_from = array_values($newNumbers)[0];
                                            }
                                        }
                                    }
                                }

                                // Calculate next date
                                $next_date = '';
                                if ($last_dt != '0000-00-00') {
                                    if (!empty($arr) && array_values($arr)[0] == '0' && !empty($newNumbers) && array_values($newNumbers)[0] == '0') {
                                        $next_date = '0000-00-00';
                                    } else {
                                        $next_arr = array_diff($arr, $newNumbers);

                                        if (empty($next_arr)) {
                                            $next_date = "completed";
                                        } else {
                                            $next_date = array_values($next_arr)[0];
                                        }
                                    }
                                }

                                // ACCUMULATE TOTALS
                                $total_period += $count_all;
                                $total_ucbp += $UCBP;
                                $total_ucp += $UCP;
                                $total_upb += $pend_count;
                                
                                // For amount, remove formatting before adding
                                $amount_numeric = (float) str_replace(',', '', $amount_total);
                                $total_amount += $amount_numeric;

                                // Prepare display values
                                $display_last_dt = ($last_dt != '0000-00-00') ? date('d-m-Y', strtotime($last_dt)) : '';
                                $display_pend_from = ($pend_from && $pend_from != 'completed' && $pend_from != '0000-00-00') ? date('d-m-Y', strtotime($pend_from)) : $pend_from;
                                $display_next_date = ($next_date && $next_date != 'completed' && $next_date != '0000-00-00') ? date('d-m-Y', strtotime($next_date)) : $next_date;
                                $display_last_dur = ($last_dur != '0000-00-00') ? date('d-m-Y', strtotime($last_dur)) : '';

                                ?>
                                    <tr>
                                        <td><?php echo $j; ?></td>
                                        <td><?php echo $distname; ?></td>
                                        <td><?php echo $blockname; ?></td>
                                        <td><?php echo $gpname; ?></td>
                                        <td><?php echo $villagename; ?></td>
                                        <td><?php echo $habitatname; ?></td>
                                        <td><?php echo $qty; ?></td>
                                        <td><?php echo $display_last_dt; ?></td>
                                        <td><?php echo $count_all; ?></td>
                                        <td><?php echo $UCBP; ?></td>
                                        <td><?php echo $UCP; ?></td>
                                        <td><?php echo $pend_count; ?></td>
                                        <td><?php echo $amount_total; ?></td>
                                        <td><?php echo $status; ?></td>
                                        <td><?php echo $display_pend_from; ?></td>
                                        <td></td>
                                        <td><?php echo $display_next_date; ?></td>
                                        <td><?php echo $display_last_dur; ?></td>
                                        <td><?php echo ""; ?></td>
                                        <td><?php echo ""; ?></td>
                                    </tr>
                                <?php
                                $j++;
                            }
                            
                            // Now update the totals display with actual calculated values
                            ?>
                            <script>
                                // Update totals display
                                document.getElementById('pdf_no_period').innerText = '<?php echo $total_period; ?>';
                                document.getElementById('pdf_total_ucbp').innerText = '<?php echo $total_ucbp; ?>';
                                document.getElementById('pdf_total_ucp').innerText = '<?php echo $total_ucp; ?>';
                                document.getElementById('pdf_total_ubp').innerText = '<?php echo $total_upb; ?>';
                                document.getElementById('pdf_total_amount').innerText = '<?php echo number_format($total_amount, 2); ?>';
                            </script>
                            <?php
                        } else {
                            echo '<tr><td colspan="20"><center>No Record Found</center></td></tr>';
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

    // Update the totals in the HTML before generating PDF
    $html = str_replace(
        array(
            'id="pdf_no_period">0</span>',
            'id="pdf_total_ucbp">0</span>',
            'id="pdf_total_ucp">0</span>',
            'id="pdf_total_ubp">0</span>',
            'id="pdf_total_amount">0.00</span>'
        ),
        array(
            'id="pdf_no_period">' . $total_period . '</span>',
            'id="pdf_total_ucbp">' . $total_ucbp . '</span>',
            'id="pdf_total_ucp">' . $total_ucp . '</span>',
            'id="pdf_total_ubp">' . $total_upb . '</span>',
            'id="pdf_total_amount">' . number_format($total_amount, 2) . '</span>'
        ),
        $html
    );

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
            .totals-section {
                margin-top: 20px;
                margin-bottom: 20px;
                padding: 15px;
                border: 1px solid #ccc;
                background-color: #f9f9f9;
                border-radius: 5px;
            }
            .totals-section h4 {
                margin-top: 0;
                color: #333;
            }
        </style>';

    $mpdf->WriteHTML($stylesheet, 1);
    $mpdf->WriteHTML($html, 2);
    $mpdf->Output('cmc_billing_conversion.pdf', 'D');
}
?>