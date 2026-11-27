<?php
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include('../../../workflownotif.php');

    include_once("../../../mpdf/mpdf/vendor/autoload.php");
    include_once('../../../corporate_sales/commonFunction.php');
    include_once('../../../approvalmatrixfunction.php');

    date_default_timezone_set("Asia/Kolkata");

    // $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'c', 
        'format' => 'A4',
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
            <div style="text-align: center;" >
                <h2 colspan="16" align="center" style="font-size: 14px;"> Category All List</h2>
            </div>');
    $mpdf->setFooter('{PAGENO}');

    $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
    if ($action == "category_all") {
        $sessionid = $_SESSION['ERP_SESS_ID'];

        $category_id = isset($_REQUEST['category_id']) ? intval($_REQUEST['category_id']) : 0;
        $code_id = isset($_REQUEST['code_id']) ? intval($_REQUEST['code_id']) : 0;
        $created_by = isset($_REQUEST['created_by']) ? intval($_REQUEST['created_by']) : 0;
        $from_date = isset($_REQUEST['from_date']) ? trim($_REQUEST['from_date']) : '';
        $to_date = isset($_REQUEST['to_date']) ? trim($_REQUEST['to_date']) : '';
        $searchall = isset($_REQUEST['searchall']) ? trim($_REQUEST['searchall']) : '';

        $where = " WHERE 1=1 ";

        if ($category_id != 0) {
            $where .= " AND c.id = '$category_id'";
        }

        if ($code_id != 0) {
            $where .= " AND c.id = '$code_id'";
        }

        if ($created_by != 0) {
            $where .= " AND c.created_by = '$created_by'";
        }

        if ($from_date != '' && $to_date != '') {
            $from_date_db = mysqli_real_escape_string($con, $from_date);
            $to_date_db = mysqli_real_escape_string($con, $to_date);
            $where .= " AND DATE(c.created_date) BETWEEN '$from_date_db' AND '$to_date_db'";
        } elseif ($from_date != '') {
            $from_date_db = mysqli_real_escape_string($con, $from_date);
            $where .= " AND DATE(c.created_date) >= '$from_date_db'";
        } elseif ($to_date != '') {
            $to_date_db = mysqli_real_escape_string($con, $to_date);
            $where .= " AND DATE(c.created_date) <= '$to_date_db'";
        }

        if ($searchall != '') {
            $searchall_db = mysqli_real_escape_string($con, $searchall);
            $where .= " AND (c.mastcategory_name LIKE '%$searchall_db%' OR c.mastcategory_code LIKE '%$searchall_db%' OR emp.fullname LIKE '%$searchall_db%')";
        }
        ?>
            <div id="page_print">
                <div id="print_header"></div>
                <div id="print_body">
                    <div class="full_page">
                        <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                            <thead>
                                <tr>
                                    <th> Sl No. </th>
                                    <th>Category Name</th>
                                    <th>Category Code</th>
                                    <th>Created By</th>
                                    <th>Added On</th>
                                    <th>Updated By</th>
                                    <th>Updated On</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                              $test = "SELECT c.* FROM bidder_categorymaster c LEFT JOIN mstr_emp emp ON c.created_by = emp.id $where ORDER BY id DESC";
                                    $result = mysqli_query($con, $test);
                                    if (!$result) {
                                        die('SQL Error: ' . mysqli_error($con));
                                    }
                                    $i = 1;
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($fetch = mysqli_fetch_object($result)) {
                                            $mastcategory_name = $fetch->mastcategory_name;
                                            $mastcategory_code = $fetch->mastcategory_code;
                                            $created_bynm = getAllemployeedetails($con, $fetch->created_by);
                                            $created_date = date('d-m-Y H:i:s', strtotime($fetch->created_date));
                                            $updated_bynm = ($fetch->updated_by != 0) ? getAllemployeedetails($con, $fetch->updated_by) : 'N/A';
                                            $updated_date = !empty($fetch->updated_date) ? date('d-m-Y H:i:s', strtotime($fetch->updated_date)) : 'N/A';
                                            ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo htmlspecialchars($mastcategory_name); ?></td>
                                                    <td><?php echo htmlspecialchars($mastcategory_code); ?></td>
                                                    <td><?php echo $created_bynm; ?></td>
                                                    <td><?php echo htmlspecialchars($created_date); ?></td>
                                                    <td><?php echo $updated_bynm; ?></td>
                                                    <td><?php echo htmlspecialchars($updated_date); ?></td>
                                                </tr>
                                            <?php
                                            $i++;
                                        }
                                    } else {
                                        echo '<tr><td colspan="5"><center>No Record Found</center></td></tr>';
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
        $mpdf->Output('category_all_list.pdf', 'D');
    }
?>