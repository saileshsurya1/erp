<?php
ob_start();
session_start();
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

if (isset($_POST['mode'])) {
    $mode = $_POST['mode'];
} elseif (isset($_GET['mode'])) {
    $mode = $_GET['mode'];
}

if ($mode === 'exceldata') {

    $filename = "Buffer_Days_Details.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: text/csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    $output = fopen('php://output', 'w');

    $lineData = ["SL.NO", "UNIQUE ID", "CREATED BY", "CREATED DATE"];

    fputcsv($output, $lineData);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $sessionid          = $_SESSION['ERP_SESS_ID'];
        $limit              = isset($_POST['limit']) ? $_POST['limit'] : '';
        $start              = isset($_POST['start']) ? $_POST['start'] : '';
        $unique             = isset($_POST['unique']) ? $_POST['unique'] : '';
        $created_by         = isset($_POST['created_by']) ? $_POST['created_by'] : '';
        $create_on         = isset($_POST['create_on']) ? $_POST['create_on'] : '';
        $query              = isset($_POST['query']) ? $_POST['query'] : '';
        $search_input_all   = isset($_POST['search_input_all']) ? $_POST['search_input_all'] : '';

        if ($unique != '') {
            $query .= " AND x.`unique_id` LIKE '%" . mysqli_real_escape_string($con, $unique) . "%'";
        }

        if ($created_by != '') {
            $query .= " AND x.`created_by` LIKE '%" . mysqli_real_escape_string($con, $created_by) . "%'";
        }

        if ($create_on) {
            $query .= " AND x.`created_on` LIKE '%" . mysqli_real_escape_string($con, $create_on) . "%'";
        }
        
        if ($search_input_all !== '') {

            $is_date = false;
            $dateFormats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d', 'd-m-Y H:i:s'];

            for ($i = 0; $i < count($dateFormats); $i++) {
                $format = $dateFormats[$i];
                $date = DateTime::createFromFormat($format, $search_input_all);
                if ($date && $date->format($format) === $search_input_all) {
                    if ($format === 'd-m-Y H:i:s') {
                        $formattedDateTime = $date->format('Y-m-d H:i:s');
                        $query .= " AND (x.created_on = '" . $formattedDateTime . "')";
                    } else {
                        $formattedDate = $date->format('Y-m-d');
                        $query .= " AND (DATE(x.created_on) = '" . $formattedDate . "')";
                    }
                    $is_date = true;
                    break;
                }
            }

            if (!$is_date) {
                $query .= " AND (x.`unique_id` LIKE '%" . $search_input_all . "%' OR mp.`fullname` LIKE '%" . $search_input_all . "%' OR x.`created_on` LIKE '%" . $search_input_all . "%')";
            }
        }

        $query .= " ORDER BY x.`id` DESC ";
        // echo $query; exit();
        $result = mysqli_query($con, $query);
        $i = 1; 
        
        if (mysqli_num_rows($result) > 0) {
            while ($fetch = mysqli_fetch_object($result)) {

                $uniqueid = $fetch->unique_id;

                $created_by = getAllemployeedetails($con, $fetch->created_by, true);

                $created_date = date('d-m-Y H:i:s', strtotime($fetch->created_on));
    
                $slno = $i++;
                $lineData = [$slno, $uniqueid, $created_by, $created_date];
                fputcsv($output, $lineData);
            
            }
        }
    }
    // fclose($output);
    // exit();
    fclose($output);
    ob_end_flush();
    exit;
} else if ($mode === 'excelview') {

    ob_clean();
    $filename = "BUFFER_DAYS_VIEW" . date('Ymd_His') . ".xls";
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Pragma: no-cache");
    header("Expires: 0");

    $mode    = $_GET['mode'];
    $id      = $_GET['id'];

    $query = mysqli_query($con, "SELECT * FROM master_testrestriction_buffer_date WHERE id = '$id'");

    $fetch = mysqli_fetch_object($query);

?>
    <div id="page_print">
        <div id="print_body">
            <div class="full_page">
                <table border="1">
                    <thead class="bg-dark">
                        <tr style="background-color: #668CB5; color: #ffffff;">
                            <th colspan='3'>Basic Details</th>
                        </tr>
                        <tr style="background-color: #e9ecef;">
                            <th>UNIQUE ID</th>
                            <th>CREATED BY</th>
                            <th>CREATED ON</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $fetch->unique_id; ?></td>

                            <td><?php echo getAllemployeedetails($con, $fetch->created_by); ?></td>

                            <td><?php echo date('d-m-Y H:i:s', strtotime($fetch->created_on)); ?></td>
                        </tr>
                    </tbody>
                </table>

                <!-- BUFFER DAYS DETAIL -->
                <table border="1">
                    <thead class="bg-dark">
                        <tr style="background-color: #668CB5; color: #ffffff;">
                            <th colspan='6'>Buffer Days Details</th>
                        </tr>
                        <tr style="background-color: #e9ecef;">
                            <th>SL NO</th>
                            <th>FREQUENCY</th>
                            <th>BUFFER DAYS</th>
                            <th>CREATED BY</th>
                            <th>CREATED ON</th>
                            <th>IP ADDRESS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $i = 1;
                            $bufferquery = mysqli_query($con, "SELECT y.*, md.mstr_type_name FROM master_testrestriction_buffer_date_dtls y LEFT JOIN master_testrestriction_buffer_date a ON a.id = y.buffer_date_id LEFT JOIN master_type_dtls md ON y.frequency_name = md.id WHERE a.id = '$id' ORDER BY y.id DESC");
                            if (mysqli_num_rows($bufferquery) > 0) {
                                while ($bufferfatch = mysqli_fetch_object($bufferquery)) {
                            ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>

                                    <td><?php echo $bufferfatch->mstr_type_name; ?></td>

                                    <td><?php echo $bufferfatch->buffer_days; ?></td>

                                    <td><?php echo getAllemployeedetails($con, $bufferfatch->created_by); ?></td>

                                    <td><?php echo date('d-m-Y H:i:s', strtotime($bufferfatch->created_on)); ?></td>

                                    <td><?php echo $bufferfatch->ip_address; ?></td>
                                </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="5" class="text-center text-muted">No Buffer Days Details Found.</td></tr>';
                            }
                            ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php
    exit();
}
?>