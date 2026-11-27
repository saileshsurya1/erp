<?php
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');

$sessionid = $_SESSION['ERP_SESS_ID'];

$mpdf = new mPDF('c',    // mode - default ''
'A4-L',    // format - A4 Landscape
11,     // font size - default 0
'Times New Roman',    // default font family
10,    // margin_left
10,    // margin right
10,    // margin top
10,    // margin bottom
5,     // margin header
5,     // margin footer
'L');  // L - landscape, P - portrait

//Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();
?>

<div id="page_print">
    <div id="print_header"></div>
        <div id="print_body">
        <div class="full_page">
            <h2 align="center">ALL LOGIN LOGS DETAILS LIST</h2>
            <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                <thead>
                <tr bgcolor="#bce8f1;">
                    <th>Sl No</th>
                    <th>Employee Name</th>
                    <th>Employee ID</th>
                    <th>Department</th>
                    <th>Location</th>
                    <th>Position</th>
                    <th>Reporting Authority</th>
                    <th>Login Date</th>
                    <th>Login Time</th>
                    <th>IP Address</th>
                </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($_GET['query'])){
                            $query = $_GET['query'];
                        }

                        $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
                        $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
                        $srcname = isset($_GET['srcname']) ? $_GET['srcname'] : '';
                        $srcempid = isset($_GET['srcempid']) ? $_GET['srcempid'] : '';
                        $srcdepartment = isset($_GET['srcdepartment']) ? $_GET['srcdepartment'] : '';
                        $srclocation = isset($_GET['srclocation']) ? $_GET['srclocation'] : '';
                        $srcposition = isset($_GET['srcposition']) ? $_GET['srcposition'] : '';
                        $srcauthname = isset($_GET['srcauthname']) ? $_GET['srcauthname'] : '';
                        $time = isset($_GET['time']) ? $_GET['time'] : '';
                        $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';
        
                        if ($newfrmDate !== 'null' && $newtoDate !== 'null' && $newfrmDate !== '' && $newtoDate !== '') {
                            $query .= " AND date(t.`date_time`) BETWEEN '$newfrmDate' AND '$newtoDate'";
                        } else if ($newfrmDate !== 'null' && $newfrmDate !== '') {
                            $query .= " AND t.`date_time` LIKE '%$newfrmDate%'";
                        } else if ($newtoDate !== 'null' && $newtoDate !== '') {
                            $query .= " AND t.`date_time` LIKE '%$newtoDate%'";
                        }
                        
                        if ($srcname != '') {
                            $query .= " AND b.`id`='$srcname'";
                        }
                        
                        if ($srcempid != '') {
                            $query .= " AND a.`employee_id`='$srcempid'";
                        }
                        
                        if ($srcdepartment != '') {
                            $query .= " AND d.`id`='$srcdepartment'";
                        }
                        
                        if ($srclocation != '') {
                            $query .= " AND l.`id`='$srclocation'";
                        }
                        
                        if ($srcposition != '') {
                            $query .= " AND a.`position`='$srcposition'";
                        }
                        
                        if ($srcauthname != '') {
                            $query .= " AND a.`reporting_person`='$srcauthname'";
                        }
                        
                        if ($time != '') {
                            $query .= " AND DATE_FORMAT(t.`date_time`, '%H:%i') = '$time'";
                        }
                        
                        if ($search_input_all != '') {
                            $query .= " AND (b.`fullname` LIKE '%" . $search_input_all . "%' 
                                OR a.`employee_id` LIKE '%" . $search_input_all . "%' 
                                OR d.`dept_name` LIKE '%" . $search_input_all . "%' 
                                OR l.`lname` LIKE '%" . $search_input_all . "%' 
                                OR a.`position` LIKE '%" . $search_input_all . "%' 
                                OR b1.`fullname` LIKE '%" . $search_input_all . "%'
                                OR DATE_FORMAT(t.`date_time`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%'
                                OR DATE_FORMAT(t.`date_time`, '%H:%i') LIKE '%" . $search_input_all . "%'
                                OR t.`ip_addr` LIKE '%" . $search_input_all . "%')";
                        }
                        
                        $sortby = " ORDER BY t.`date_time` DESC";
                        $query .= $sortby;
                        $result = mysqli_query($con, $query);
                        
                        $i = 1;
                        while ($fetch = mysqli_fetch_object($result)) {
                            $slno = $i++;
                            $fullname = $fetch->fullname;
                            $employee_id = $fetch->employee_id;
                            $dept_name = $fetch->dept_name;
                            $location = $fetch->lname;
                            $position = $fetch->position;
                            $reporting_person = $fetch->reporting_person;
                            $ip_addr = $fetch->ip_addr;
                            $login_date = date('d-m-Y', strtotime($fetch->date_time));
                            $login_time = date('h:ia', strtotime($fetch->date_time));
                    ?>
                            <tr>
                                <td><?php echo $slno; ?></td>
                                <td><?php echo $fullname; ?></td>
                                <td><?php echo $employee_id; ?></td>
                                <td><?php echo $dept_name; ?></td>
                                <td><?php echo $location; ?></td>
                                <td><?php echo $position; ?></td>
                                <td><?php echo $reporting_person; ?></td>
                                <td><?php echo $login_date; ?></td>
                                <td><?php echo $login_time; ?></td>
                                <td><?php echo $ip_addr; ?></td>
                            </tr>
                    <?php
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
        font-size: 5px;
    }
    th, td {
        border: 1px solid black;
        padding: 3px;
        text-align: left;
    }
    th {
        background-color: #bce8f1;
    }
    h2 {
        margin-bottom: 15px;
    }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('all_login_logs_report.pdf', 'D');
exit;