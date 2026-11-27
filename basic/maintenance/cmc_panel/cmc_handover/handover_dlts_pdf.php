<?php
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    include_once("../../../mpdf/mpdf/vendor/autoload.php");

    $prj_id = $_REQUEST['prj_id'];
    $subprj_id = $_REQUEST['subprj_id'];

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
                <h2 colspan="16" align="center" style="font-size: 14px;"> CMC Handover Request</h2>
            </div>');
    $mpdf->setFooter('{PAGENO}');

    $action = $_REQUEST['action'];
    if ($action == "handover") {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $state = $_REQUEST['state'];
        $dist = $_REQUEST['dist'];
        $block = $_REQUEST['block'];
        $gp = $_REQUEST['gp'];
        $habit = $_REQUEST['habit'];
        $searchall = trim($_REQUEST['searchall']);


        if ($state != "") {
            $wherecon .= "AND y.state = '$state' ";
        }
        if ($dist != "") {
            $wherecon .= "AND y.dist = '$dist' ";
        }
        if ($block != "") {
            $wherecon .= "AND y.block = '$block' ";
        }
        if ($gp != "") {
            $wherecon .= "AND y.gp='$gp' ";
        }
        if ($habit != "") {
            $wherecon .= "AND y.habitat='$habit' ";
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
                        s.sname LIKE '%$searchall%' OR
                        d.distname LIKE '%$searchall%' OR
                        b.blockname LIKE '%$searchall%' OR
                        g.gpname LIKE '%$searchall%' OR
                        y.habitat LIKE '%$searchall%' OR
                        y.unit_no LIKE '%$searchall%' OR
                        y.complet_unit LIKE '%$searchall%'
                           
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
                                    <th>Project</th>
                                    <th>Sub Project</th>
                                    <th>State</th>
                                    <th>District</th>
                                    <th>Block</th>
                                    <th>Gramapanchayat</th>
                                    <th>Habitat</th>
                                    <th>Unit</th>
                                    <th>WC</th>
                                    <th>Raise Unit</th>
                                    <th>Handover</th>
                                    <th>Review</th>
                                    <th>Accept Pending</th>
                                    <th>Pending Raised</th>
                                    <th>Tr St</th>
                                    <th>Tr Comp</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $test = "SELECT x.id,x.project,x.sub_project,s.sname,p.pname,sp.spname,d.distname,b.blockname,g.gpname,y.habitat,y.unit_no,y.complet_unit,y.tr_st, y.tr_comp,y.p_id FROM main_prj x LEFT JOIN main_prj_details y ON x.id = y.p_id LEFT JOIN prj_project p ON p.id = x.project LEFT JOIN prj_subproject sp ON sp.id = x.sub_project LEFT JOIN prj_district d ON d.id = y.dist LEFT JOIN prj_block b ON b.id = y.block LEFT JOIN prj_gpanchayat g ON g.id = y.gp LEFT JOIN prj_state s ON s.id = y.state  WHERE x.project = '$prj_id' AND x.sub_project = '$subprj_id' $wherecon AND y.status = '1' GROUP BY y.habitat ORDER BY x.id DESC"; 

                                    $result = mysqli_query($con,$test);
                                    if (!$result) {
                                        die('SQL Error: ' . mysqli_error($con));
                                    }
                                    $i = 1;
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($fetch = mysqli_fetch_object($result)) {
                                            $row_id = $fetch->p_id;
                                            $prj_id = $fetch->project;
                                            $subprj_id = $fetch->sub_project;
                                            $prj_nm = $fetch->pname;
                                            $subprj_nm = $fetch->spname;
                                            $state_nm = $fetch->sname;
                                            $dist_nm = $fetch->distname;
                                            $blk_nm = $fetch->blockname;
                                            $gp_nm = $fetch->gpname;
                                            $habit_nm = $fetch->habitat;
                                            $total_unit = $fetch->unit_no;
                                            $comp_unit = $fetch->complet_unit;

                                            $comp = mysqli_query($con, "SELECT SUM(`raise_unit`) AS raise_unit FROM  main_prj_details WHERE habitat = '$habit_nm' AND p_id= '$row_id' AND status='1'");
                                            $total_comp = mysqli_fetch_object($comp);
                                            $raise_unit = $total_comp->raise_unit;

                                            $hand_over = mysqli_query($con,"SELECT sum(accept) as sum_accept FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habit_nm'AND status='1'");
                                            if(mysqli_num_rows($hand_over)>0){
                                                $fetch_handover = mysqli_fetch_object($hand_over);
                                                $handovered = $fetch_handover->sum_accept;
                                            }

                                            $review = mysqli_query($con,"SELECT sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habit_nm'AND status='1'");
                                            if(mysqli_num_rows($review)>0){
                                                $fetch_review = mysqli_fetch_object($review);
                                                $review =$fetch_review->sum_review;
                                            }else{
                                                $review = "0";
                                            }

                                            $acpt_pending = $raise_unit-($handovered+$review);
                                            $pending_raise = $total_unit - $handovered - $acpt_pending;

                                            ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $prj_nm; ?></td>
                                                    <td><?php echo $subprj_nm; ?></td>
                                                    <td><?php echo $state_nm; ?></td>
                                                    <td><?php echo $dist_nm; ?></td>
                                                    <td><?php echo $blk_nm; ?></td>
                                                    <td><?php echo $gp_nm; ?></td>
                                                    <td><?php echo $habit_nm; ?></td>
                                                    <td><?php echo $total_unit; ?></td>
                                                    <td><?php echo $comp_unit; ?></td>
                                                    <td><?php echo $raise_unit; ?></td>
                                                    <td><?php echo $handovered; ?></td>
                                                    <td><?php echo $review; ?></td>
                                                    <td><?php echo $acpt_pending; ?></td>
                                                    <td><?php echo $pending_raise; ?></td>
                                                    <td><?php echo $fetch->tr_st != '' ? $fetch->tr_st : ''; ?></td>
                                                    <td><?php echo $fetch->tr_comp != '' ? $fetch->tr_comp : ''; ?></td>
                                                    <td><?php echo $handovered == $raise_unit ? 'Approved' : 'Pending'; ?></td>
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
        $mpdf->Output('cmc handover request.pdf', 'D');
    }
?>