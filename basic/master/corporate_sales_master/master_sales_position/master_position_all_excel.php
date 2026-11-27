<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename = "Position all list" . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include('../../../workflownotif.php');
    include_once('../../../corporate_sales/commonFunction.php');
    include_once('../../../approvalmatrixfunction.php');

    date_default_timezone_set("Asia/Kolkata");
?>
<table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
    <thead class="bg-dark">
        <tr>
            <th> Sl No. </th>
            <th>Position Name</th>
            <th>Created By</th>
            <th>Added On</th>
            <th>Updated By</th>
            <th>Updated On</th>
        </tr>
    </thead>
    <tbody>
    <?php
        $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
        if ($action == "position_all") {
            $sessionid = $_SESSION['ERP_SESS_ID'];

            $position_id = isset($_REQUEST['position_id']) ? intval($_REQUEST['position_id']) : 0;
            $created_by = isset($_REQUEST['created_by']) ? intval($_REQUEST['created_by']) : 0;
            $from_date = isset($_REQUEST['from_date']) ? trim($_REQUEST['from_date']) : '';
            $to_date = isset($_REQUEST['to_date']) ? trim($_REQUEST['to_date']) : '';
            $searchall = isset($_REQUEST['searchall']) ? trim($_REQUEST['searchall']) : '';

            $where = " WHERE 1=1 ";

            if ($position_id != 0) {
                $where .= " AND p.id = '$position_id'";
            }

            if ($created_by != 0) {
                $where .= " AND p.created_by = '$created_by'";
            }

            if ($from_date != '' && $to_date != '') {
                $from_date_db = mysqli_real_escape_string($con, $from_date);
                $to_date_db = mysqli_real_escape_string($con, $to_date);
                $where .= " AND DATE(p.created_date) BETWEEN '$from_date_db' AND '$to_date_db'";
            } elseif ($from_date != '') {
                $from_date_db = mysqli_real_escape_string($con, $from_date);
                $where .= " AND DATE(p.created_date) >= '$from_date_db'";
            } elseif ($to_date != '') {
                $to_date_db = mysqli_real_escape_string($con, $to_date);
                $where .= " AND DATE(p.created_date) <= '$to_date_db'";
            }

            if ($searchall != '') {
                $searchall_db = mysqli_real_escape_string($con, $searchall);
                $where .= " AND p.posmast_name LIKE '%$searchall_db%'  OR emp.fullname LIKE '%$searchall_db%'";
            }

            $test = "SELECT p.* FROM bidder_positionmaster p LEFT JOIN mstr_emp emp ON p.created_by = emp.id $where ORDER BY id DESC";
            $result = mysqli_query($con, $test);
            if (!$result) {
                die('SQL Error: ' . mysqli_error($con));
            }
            $i = 1;
            if (mysqli_num_rows($result) > 0) {
                while ($fetch = mysqli_fetch_object($result)) {
                    $posmast_name = $fetch->posmast_name;
                    $created_bynm = getAllemployeedetails($con, $fetch->created_by);
                    $created_date = date('d-m-Y H:i:s', strtotime($fetch->created_date));
                    $updated_bynm = ($fetch->updated_by != 0) ? getAllemployeedetails($con, $fetch->updated_by) : 'N/A';
                    $updated_date = !empty($fetch->updated_date) ? date('d-m-Y H:i:s', strtotime($fetch->updated_date)) : 'N/A';
                    ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo htmlspecialchars($posmast_name); ?></td>
                            <td><?php echo $created_bynm; ?></td>
                            <td><?php echo htmlspecialchars($created_date); ?></td>
                            <td><?php echo $updated_bynm; ?></td>
                            <td><?php echo htmlspecialchars($updated_date); ?></td>
                        </tr>
                    <?php
                    $i++;
                }
            } else {
                echo '<tr><td colspan="4"><center>No Record Found</center></td></tr>';
            }
        }
    ?>
    </tbody>
</table>