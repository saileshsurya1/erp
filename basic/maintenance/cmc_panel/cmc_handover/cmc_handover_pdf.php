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
                <h2 colspan="16" align="center" style="font-size: 14px;"> CMC Handover</h2>
            </div>');
    $mpdf->setFooter('{PAGENO}');

    $action = $_REQUEST['action'];
    if ($action == "cmc_handover") {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $prj_id = $_REQUEST['project'];
        $sprj_id = $_REQUEST['subproject'];
        $from_dt = $_REQUEST['from_dt'];
        $to_dt = $_REQUEST['to_dt'];
        $sts = $_REQUEST['sts'];
        $searchall = trim($_REQUEST['searchall']);


        if ($prj_id != "") {
            $wherecon .= "AND x.project = '$prj_id' ";
        }
        
        if ($sprj_id != "") {
            $wherecon .= "AND x.sub_project = '$sprj_id' ";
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
                        sp.spname LIKE '%$searchall%'
                           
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
                                    <th>SlNo</th>
                                    <th>Project Name</th>
                                    <th>SubProject Name</th>
                                    <th>Total Unit</th>
                                    <th>Raised</th>
                                    <th>Pending</th>
                                    <th>Raised Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $test = "SELECT x.id,x.project,x.sub_project,p.pname,sp.spname,x.created_on FROM  main_prj x INNER JOIN main_prj_details y ON x.unique_id = y.unique_id INNER JOIN prj_project p ON p.id = x.project INNER JOIN prj_subproject sp ON sp.id = x.sub_project $wherecon GROUP BY x.sub_project ORDER BY x.id DESC"; 

                                    $result = mysqli_query($con,$test);
                                    if (!$result) {
                                        die('SQL Error: ' . mysqli_error($con));
                                    }
                                    $i = 1;
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($fetch = mysqli_fetch_object($result)) {
                                            $prj_id = $fetch->project;
                                            $subprj_id = $fetch->sub_project;
                                            $prj_nm = $fetch->pname;
                                            $subprj_nm = $fetch->spname;
                                            $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));

                                            
                                            $last_no = mysqli_query($con, "SELECT x.id AS xid, z.id AS zid, SUM(z.qty) AS zqty FROM prj_order x LEFT JOIN prj_order_details y ON x.unique_id = y.unique_id LEFT JOIN prj_order_add z ON x.unique_id = z.unique_id WHERE x.project_name = '".$prj_id."' AND y.sp_name = '".$subprj_id."' ");
                                            $fetch_u = mysqli_fetch_object($last_no);
                                            $unit = $fetch_u->zqty;

                                            $chk_ttl = mysqli_query($con, "SELECT  x.id, SUM(x.raise_unit) AS total_raise_unit FROM main_prj_details x LEFT JOIN main_prj y ON x.p_id = y.id WHERE 
                                            y.project = '$prj_id' AND y.sub_project = '$subprj_id' ");
                                            $fetch_tttl = mysqli_fetch_object($chk_ttl);
                                            $total_raise_unit = $fetch_tttl->total_raise_unit;
                                            //$pending = $unit - $total_raise_unit;
                                            $chk_review = mysqli_query($con, "SELECT SUM(review) AS total_review 
                                                FROM main_accept 
                                                WHERE p_id = '$prj_id' AND s_id = '$subprj_id' AND status = '1' ");
                                            $fetch_review = mysqli_fetch_object($chk_review);
                                            $total_review =  $fetch_review->total_review ;
                            
                                            // Net raised = raw raise total minus whatever is still just "in review" / not finalized
                                            $total_raise_unit = $total_raise_unit - $total_review;
                            
                                            $pending = $unit - $total_raise_unit;

                                            ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $prj_nm; ?></td>
                                                    <td><?php echo $subprj_nm; ?></td>
                                                    <td><?php echo $unit; ?></td>
                                                    <td><?php echo $total_raise_unit; ?></td>
                                                    <td><?php echo $pending; ?></td>
                                                    <td><?php echo $created_on; ?></td>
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
        $mpdf->Output('cmc handover.pdf', 'D');
    }
?>