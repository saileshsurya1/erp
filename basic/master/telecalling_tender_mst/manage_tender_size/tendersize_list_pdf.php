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
    // $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
            <div style="text-align: center; ">
                <h3 colspan="16" align="center" >Tender Size Master</h3>
            </div>');
    $mpdf->setFooter('{PAGENO}');

    $action = $_REQUEST['action'];
    if ($action == "tendsize_dlts") {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $tendersize = $_REQUEST['tendersize'];
        $createby = $_REQUEST['created_id'];
        $from_dt = $_REQUEST['from_dt'];
        $to_dt = $_REQUEST['to_dt'];
        $searchall = trim($_REQUEST['searchall']);

        // Construct WHERE clause
        $wherecon = "";
        $wherecon1 = "";

        if ($tendersize != "") {
            $wherecon .= "AND x.id='$tendersize' ";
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
                    $wherecon .= " AND ( date(x.created_on) = '" . $searchall1 . "' )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                        x.tender_size LIKE '%$searchall%' OR
                        m.fullname LIKE '%$searchall%'  
                           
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
                                    <th>Tender Size</th>
                                    <th>Created By</th>
                                    <th>Creation On</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                   echo $test = "SELECT x.id,x.tender_size,x.created_by,x.created_on,m.fullname FROM mstr_tendersize x LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE x.status = '1' $wherecon ORDER BY x.id DESC"; 

                                    $result = mysqli_query($con,$test);
                                    if (!$result) {
                                        die('SQL Error: ' . mysqli_error($con));
                                    }
                                    $i = 1;
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($fetch = mysqli_fetch_object($result)) {
                                            $main_id = $fetch->id;
                                            $tender_size = $fetch->tender_size;
                                            $created_by = $fetch->created_by;
                                            $created_bynm = getAllemployeedetails($con, $created_by);
                                            $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));

                                            ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $tender_size; ?></td>
                                                    <td><?php echo $created_bynm; ?></td>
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
        $mpdf->Output('Tendersize_list.pdf', 'D');
    }
?>