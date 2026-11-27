<?php
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('function.php');

$sessionid = $_SESSION['ERP_SESS_ID'];

$mpdf = new mPDF(
    'c',    // mode - default ''
    'A3-L',    // format - A3 Landscape
    11,     // font size - default 0
    'Calibri',    // default font family
    10,    // margin_left
    10,    // margin right
    10,    // margin top
    10,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L'
);  // L - landscape, P - portrait

//Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();
?>

<div id="page_print">
    <div id="print_header"></div>
    <div id="print_body">
        <div class="full_page">
            <h2 align="center">ALL ACTIVITIES DETAILS LIST</h2>
            <table border="1" style="border-collapse: collapse;font-family: Arial;">
                <thead>
                    <tr bgcolor="#bce8f1;">
                        <th>Sl No</th>
                        <th>Employee Name</th>
                        <th>Employee ID</th>
                        <th>Department</th>
                        <th>Location</th>
                        <th>Position</th>
                        <th>Module</th>
                        <th>Sub Module</th>
                        <th>Sub Sub Module</th>
                        <th>Sub Sub Module 2</th>
                        <th>Status</th>
                        <th>IP Address</th>
                        <th>Created On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($_POST['query'])) {
                        $query = $_POST['query'];
                    }

                    $newfrmDate = isset($_POST['fromDate']) ? $_POST['fromDate'] : '';
                    $newtoDate = isset($_POST['toDate']) ? $_POST['toDate'] : '';
                    $srcname = isset($_POST['srcname']) ? $_POST['srcname'] : '';
                    $srcempid = isset($_POST['srcempid']) ? $_POST['srcempid'] : '';
                    $srcdepartment = isset($_POST['srcdepartment']) ? $_POST['srcdepartment'] : '';
                    $srclocation = isset($_POST['srclocation']) ? $_POST['srclocation'] : '';
                    $srcposition = isset($_POST['srcposition']) ? $_POST['srcposition'] : '';
                    $srcmodule = isset($_POST['srcmodule']) ? $_POST['srcmodule'] : '';
                    $srcsubmodule = isset($_POST['srcsubmodule']) ? $_POST['srcsubmodule'] : '';
                    // $srcsubsubmodule = isset($_POST['srcsubsubmodule']) ? $_POST['srcsubsubmodule'] : '';
                    // $srcsubsubmodule2 = isset($_POST['srcsubsubmodule2']) ? $_POST['srcsubsubmodule2'] : '';

                    $search_input_all = isset($_POST['search_input_all']) ? $_POST['search_input_all'] : '';

                    if ($newfrmDate !== 'null' && $newtoDate !== 'null' && $newfrmDate !== '' && $newtoDate !== '') {
                        $query .= " AND date(t.`created_on`) BETWEEN '$newfrmDate' AND '$newtoDate'";
                    } else if ($newfrmDate !== 'null' && $newfrmDate !== '') {
                        $query .= " AND t.`created_on` LIKE '%$newfrmDate%'";
                    } else if ($newtoDate !== 'null' && $newtoDate !== '') {
                        $query .= " AND t.`created_on` LIKE '%$newtoDate%'";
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

                    if ($srcmodule != '') {
                        $query .= " AND t.`module`='$srcmodule'";
                    }

                    if ($srcsubmodule != '') {
                        $query .= " AND t.`sub_module`='$srcsubmodule'";
                    }

                    if ($search_input_all != '') {
                        $query .= " AND (b.`fullname` LIKE '%" . $search_input_all . "%' 
                                OR a.`employee_id` LIKE '%" . $search_input_all . "%' 
                                OR d.`dept_name` LIKE '%" . $search_input_all . "%' 
                                OR l.`lname` LIKE '%" . $search_input_all . "%' 
                                OR a.`position` LIKE '%" . $search_input_all . "%' 
                                OR t.`module` LIKE '%" . $search_input_all . "%' 
                                OR t.`sub_module` LIKE '%" . $search_input_all . "%'
                                OR t.`sub_sub_module` LIKE '%" . $search_input_all . "%'
                                OR t.`sub_sub_module2` LIKE '%" . $search_input_all . "% 
                                OR t.`status_details` LIKE '%" . $search_input_all . "%' 
                                OR t.`ip_address` LIKE '%" . $search_input_all . "%' 
                                OR DATE_FORMAT(t.`created_on`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%')";
                    }

                    $sortby = " ORDER BY t.`created_on` DESC";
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
                        $module = $fetch->module;
                        $sub_module = $fetch->sub_module;
                        $sub_sub_module = $fetch->sub_sub_module ? $fetch->sub_sub_module : 'N/A';
                        $sub_sub_module2 = $fetch->sub_sub_module2 ? $fetch->sub_sub_module2 : 'N/A';
                        $status_details = $fetch->status_details;
                        $ip_address = $fetch->ip_address;
                        $created_on = date('d-m-Y h:i A', strtotime($fetch->created_on));
                    ?>
                        <tr>
                            <td><?php echo $slno; ?></td>
                            <td><?php echo $fullname; ?></td>
                            <td><?php echo $employee_id; ?></td>
                            <td><?php echo $dept_name; ?></td>
                            <td><?php echo $location; ?></td>
                            <td><?php echo $position; ?></td>
                            <td><?php echo $module; ?></td>
                            <td><?php echo $sub_module; ?></td>
                            <td><?php echo $sub_sub_module; ?></td>
                            <td><?php echo $sub_sub_module2; ?></td>
                            <td><?php echo $status_details; ?></td>
                            <td><?php echo $ip_address; ?></td>
                            <td><?php echo $created_on; ?></td>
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
$mpdf->Output('all_activities_report.pdf', 'D');
exit;
?>