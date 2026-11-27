<?php
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    include_once("../../../mpdf/mpdf/vendor/autoload.php");

    $prj_id    = $_GET['pid'];
    $subprj_id = $_GET['sub_id'];
    $habitat   = $_GET['habitat'];
    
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
                <h5 colspan="16" align="center" style="font-size: 14px;"> CMC Handover Details</h5>
            </div>');
    $mpdf->setFooter('{PAGENO}');

    $action = $_REQUEST['action'];
    if ($action == "cmc_handover") {

        ?>
            <div id="page_print">
                <div id="print_header"></div>
                <div id="print_body">
                    <div class="full_page">
                       
                        <table width="100%" border="1" cellspacing="0" cellpadding="6">
                            <thead>
                                <tr>
                                    <th>SlNo</th>
                                    <th>Date</th>
                                    <th>Raised</th>
                                    <th>Accept</th>
                                    <th>Review</th>
                                    <th>Pending</th>
                                    <th>Attachment</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $test = "SELECT x.*,y.* FROM main_prj_details x LEFT JOIN main_prj y ON y.id = x.p_id WHERE y.project = '$prj_id' AND y.sub_project = '$subprj_id' AND x.habitat = '$habitat' AND x.status='1' ORDER BY x.id DESC"; 

                                    $result = mysqli_query($con,$test);
                                    if (!$result) {
                                        die('SQL Error: ' . mysqli_error($con));
                                    }
                                    $i = 1;
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($fetch = mysqli_fetch_object($result)) {
                                            $unique_id = $fetch->unique_id;
                                            $created_on = date('d-m-Y ', strtotime($fetch->date));
                                            $raise = $fetch->raise_unit;
                                            
                                            $hand_over = mysqli_query($con,"SELECT sum(accept)as accept FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habitat' AND `unique_id` = '$unique_id'AND status='1'" );
                                            if(mysqli_num_rows($hand_over)>0){
                                                $fetch_handover = mysqli_fetch_object($hand_over);
                                                $accept = $fetch_handover->accept;
                                            }else{
                                                $accept = 0;
                                            }
                            
                                            $review = mysqli_query($con,"SELECT sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habitat' AND `unique_id` = '$fetch->unique_id' AND status='1'");
                                            if(mysqli_num_rows($review)>0){
                                                $fetch_review = mysqli_fetch_object($review);
                                                $review = $fetch_review->sum_review;
                                            }else{
                                                $review = "0";
                                            }

                                            $pending = $raise-($accept + $review);

                                            $file_array = $fetch->comp_cert;
                                            $array = explode(",", $file_array);

                                            $file_html = "<ul>";

                                            foreach($array as $value){
                                                if($value != ""){
                                                    $file_html .= '<li><a href="../att_doc/'.$value.'" target="_blank">'.$value.'</a></li>';
                                                }
                                            }

                                            $file_html .= "</ul>";

                                            ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $created_on; ?></td>
                                                    <td><?php echo $raise; ?></td>
                                                    <td><?php echo $accept; ?></td>
                                                    <td><?php echo $review; ?></td>
                                                    <td><?php echo $pending; ?></td>
                                                    <td><?php echo $file_html; ?></td>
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

        $stylesheet = '
        <style>
            body{
                font-family: Arial, sans-serif;
                font-size:12px;
            }

            h2{
                text-align:center;
                margin-bottom:15px;
            }

            table{
                width:100%;
                border-collapse:collapse;
                margin-top:10px;
            }

            table th{
                background:#bce8f1;
                border:1px solid #000;
                text-align:center;
                font-size:12px;
                font-weight:bold;
                padding:8px;
            }

            table td{
                border:1px solid #000;
                text-align:center;
                font-size:11px;
                padding:7px;
                vertical-align:middle;
            }

            ul{
                margin:0;
                padding-left:15px;
            }

            li{
                margin:2px 0;
                font-size:10px;
            }
        </style>';

        $mpdf->WriteHTML($stylesheet, 1);

        $mpdf->WriteHTML($html, 2);
        $mpdf->Output('CMC_Handover_Report.pdf', 'D');
    }
?>