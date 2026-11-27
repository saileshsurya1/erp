<?php
    ob_start();
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');
    include_once("../../mpdf/mpdf/mpdf.php");

    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
            <div style="text-align: center; font-weight: 600;">
                <h2 colspan="16" align="center"> Add CMC Project list</h2>
            </div>');
    $mpdf->setFooter('{PAGENO}');

    $action = $_REQUEST['action'];
    if ($action == "prj_cmc") {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        // $menuid = $_REQUEST['menuid'];
        $org = $_REQUEST['org'];
        $prj_id = $_REQUEST['project'];
        $subp_id = $_REQUEST['subp'];
        $createby = $_REQUEST['createby'];
        $from_dt = $_REQUEST['from_dt'];
        $to_dt = $_REQUEST['to_dt'];
        $searchall = trim($_REQUEST['searchall']);

        // Construct WHERE clause
        $wherecon = "";
        $wherecon1 = "";

        if ($prj_id != "") {
            $wherecon .= "AND t.project_id = '$prj_id' ";
        }
        
        if ($subp_id != "") {
            $wherecon .= "AND t.subprj_id = '$subp_id' ";
        }
        if ($org != "") {
            $wherecon .= "AND t.organisation_id='$org' ";
        } 

        if ($from_dt != '' && $to_dt != '') {
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND (date(x.`dt`) BETWEEN '" . $fdt . "' AND '" . $tdt . "')";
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
                                    date(x.dt) = '" . $searchall1 . "' 
                                )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                        t.orgnisation LIKE '%$searchall%' OR
                        t.project_nm LIKE '%$searchall%' OR
                        t.total_qty LIKE '%$searchall%' OR
                        t.subprj_nm LIKE '%$searchall%' OR
                        t.total_qty LIKE '%$searchall%' 
                           
                    )";
            }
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
                                    <th>Unit Total</th>
                                    <th>Accepted</th>
                                    <th>Accept Pending</th>
                                    <th>Pending</th>
                                    <th>Start Date</th>
                                    <th>Complete Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $test = "SELECT t.* FROM (SELECT 
                                            a.id AS id,
                                            a.orgn_name        AS organisation_id,
                                            a.project_name     AS project_id,
                                            c.sp_name          AS subprj_id,
                                            po.organisation  AS orgnisation,
                                            pr.pname AS project_nm,
                                            ps.spname AS subprj_nm,
                                            SUM(b.qty) AS total_qty
                                        FROM prj_order a
                                        LEFT JOIN prj_order_add b 
                                            ON b.unique_id = a.unique_id
                                        LEFT JOIN prj_order_details c 
                                            ON c.unique_id = a.unique_id
                                        LEFT JOIN prj_project pr 
                                            ON pr.id = a.project_name
                                        LEFT JOIN prj_subproject ps 
                                            ON ps.id = c.sp_name
                                        LEFT JOIN prj_organisation po
                                            ON po.id = a.orgn_name
                                        WHERE pr.ptype = 'EPC'
                                        AND pr.status = '1'
                                        AND ps.status = '1'
                                        GROUP BY 
                                            a.orgn_name,
                                            a.project_name,
                                            c.sp_name

                                        UNION ALL

                                        SELECT 
                                            x.id AS id,
                                            x.organisation     AS organisation_id,
                                            x.project_id       AS project_id,
                                            x.subprj_id        AS subprj_id,
                                            o.organisation  AS orgnisation,
                                            p.pname AS project_nm,
                                            sp.spname AS subprj_nm,
                                            SUM(x.raise_unit) AS total_qty
                                        FROM main_prj_add x
                                        LEFT JOIN prj_project p 
                                            ON p.id = x.project_id
                                        LEFT JOIN prj_subproject sp 
                                            ON sp.id = x.subprj_id
                                        LEFT JOIN prj_organisation o 
                                            ON o.id = x.organisation
                                        WHERE p.ptype = 'EPC'
                                        AND p.status = '1'
                                        AND sp.status = '1'
                                        
                                        GROUP BY 
                                            x.organisation,
                                            x.project_id,
                                            x.subprj_id  ) AS t 
                                            WHERE 1=1 $wherecon   ORDER BY t.`id` desc"; 

                                    $result = mysqli_query($con,$test);
                                    if (!$result) {
                                        die('SQL Error: ' . mysqli_error($con));
                                    }
                                    $i = 1;
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($fetch = mysqli_fetch_object($result)) {
                                            $org_id = $fetch->organisation_id;
                                            $prj_id = $fetch->project_id;
                                            $subprj_id = $fetch->subprj_id;
                                            $org_nm = $fetch->orgnisation;
                                            $prj_nm = $fetch->project_nm;
                                            $subprj_nm = $fetch->subprj_nm;
                                            $unit = $fetch->total_qty;

                                            // Calculate accept sum
                                            $accept = 0;
                                            $acc_q = "SELECT SUM(x.`accept`) AS sum_accept
                                                FROM main_accept x
                                                WHERE x.p_id = '".$prj_id."'
                                                    AND x.s_id = '".$subprj_id."'";
                                            $acc_res = mysqli_query($con, $acc_q);
                                            if ($acc_row = mysqli_fetch_assoc($acc_res)) {
                                                $accept = $acc_row['sum_accept'] ?? 0;
                                            }

                                            // Calculate acceptance pending using first page logic
                                            $query = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, x.raise_unit AS xraise_unit 
                                                FROM `main_prj_details` x, `main_prj` y, main_accept z 
                                                WHERE x.p_id = y.id AND x.unique_id = z.unique_id 
                                                AND y.project = '$prj_id' AND y.sub_project = '$subprj_id'");

                                            if (mysqli_num_rows($query) > 0) {
                                                $detail_query = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, x.raise_unit AS xraise_unit 
                                                    FROM `main_prj_details` x, `main_prj` y 
                                                    WHERE x.p_id = y.id AND y.project = '$prj_id' AND y.sub_project = '$subprj_id' 
                                                    AND x.unique_id=y.unique_id");
                                                
                                                $arr = array();
                                                $accept_arr = array();
                                                $review_arr = array();

                                                while ($fetch_accept = mysqli_fetch_object($detail_query)) {
                                                    $accept_query = mysqli_query($con, "SELECT x.*,y.* 
                                                        FROM `main_accept` x,`main_prj_details` y 
                                                        WHERE x.`p_id`='$prj_id' AND x.`s_id`= '$subprj_id' 
                                                        AND x.`unique_id` = '$fetch_accept->unique_id' 
                                                        AND x.unique_id=y.unique_id AND x.status='1' 
                                                        GROUP BY y.p_id");
                                                    
                                                    $arr[] = $fetch_accept->xraise_unit;
                                                    
                                                    if (mysqli_num_rows($accept_query) > 0) {
                                                        while ($accept_raise = mysqli_fetch_object($accept_query)) {
                                                            $accept_arr[] = $accept_raise->accept;
                                                            $review_arr[] = $accept_raise->review;
                                                        }
                                                    }
                                                }
                                                
                                                if (empty($arr) && empty($accept_arr) && empty($review_arr)) {
                                                    $acpt_pnd = 0;
                                                } else {
                                                    $raise = array_sum($arr);
                                                    $accept_sum = array_sum($accept_arr);
                                                    $review = array_sum($review_arr);
                                                    $acpt_pnd = $raise - ($accept_sum + $review);
                                                }
                                            } else {
                                                $acpt_pnd = $unit - $accept;
                                            }

                                            // Calculate balance
                                            $balance = 0;
                                            if (($unit != '') && ($accept != '')) {
                                                $balance = $unit - ($accept + $acpt_pnd);
                                            }

                                            // Get start date
                                            $start_date = '';
                                            $start = mysqli_query($con, "SELECT x.*, y.* FROM main_prj x, main_prj_details y 
                                                WHERE x.id = y.p_id AND x.project = '" . $prj_id . "' 
                                                AND x.sub_project = '" . $subprj_id . "' ORDER BY y.id ASC LIMIT 1");
                                            if (mysqli_num_rows($start) > 0) {
                                                $fetch_start = mysqli_fetch_object($start);
                                                $start_date = $fetch_start->date;
                                            }

                                            // Get end date with time period calculation
                                            $end_date = '';
                                            $last = mysqli_query($con, "SELECT x.*, y.* FROM main_prj x, main_prj_details y 
                                                WHERE x.id = y.p_id AND x.project = '" . $prj_id . "' 
                                                AND x.sub_project = '" . $subprj_id . "' ORDER BY y.id DESC LIMIT 1");
                                            if (mysqli_num_rows($last) > 0) {
                                                $fetch_last = mysqli_fetch_object($last);
                                                $time = mysqli_query($con, "SELECT * FROM `prj_valuation` 
                                                    WHERE `project_id`='" . $prj_id . "' AND `subprj_id` = '" . $subprj_id . "' 
                                                    AND status='1'");
                                                
                                                if (mysqli_num_rows($time) > 0) {
                                                    $fetch_tyme = mysqli_fetch_object($time);
                                                    $time_period = $fetch_tyme->main_time;
                                                    $last_date = $fetch_last->date;

                                                    $date = new DateTime($last_date);
                                                    $date->modify('+' . $time_period . ' year');
                                                    $end_date = $date->format('d-m-Y');
                                                } else {
                                                    $time_alt = mysqli_query($con, "SELECT * FROM main_valuation_add 
                                                        WHERE `project_id`='$prj_id' AND `subproject_id` = '$subprj_id' 
                                                        AND status='1'");
                                                    
                                                    if (mysqli_num_rows($time_alt) > 0) {
                                                        $fetch_tyme = mysqli_fetch_object($time_alt);
                                                        $time_period = $fetch_tyme->cmc_per;
                                                        $last_date = $fetch_last->date;

                                                        $date = new DateTime($last_date);
                                                        $date->modify('+' . $time_period . ' year');
                                                        $end_date = $date->format('d-m-Y');
                                                    }
                                                }
                                            }

                                           
                                            ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $org_nm; ?></td>
                                                    <td><?php echo $prj_nm; ?></td>
                                                    <td><?php echo $subprj_nm; ?></td>
                                                    <td><?php echo $unit; ?></td>
                                                    <td><?php echo $accept; ?></td>
                                                    <td><?php echo $acpt_pnd; ?></td>
                                                    <td><?php echo $balance; ?></td>
                                                    <td><?php echo $start_date; ?></td>
                                                    <td><?php echo $end_date; ?></td>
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
        $mpdf->Output('cmc project list.pdf', 'D');
    }
?>