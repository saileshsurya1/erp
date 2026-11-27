<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename = "Category all list" . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include('../../../workflownotif.php');
    include_once('../../../telecalling_tender/commonFunction.php');
    include_once('../../../approvalmatrixfunction.php');

    date_default_timezone_set("Asia/Kolkata");
?>
<table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
    <thead class="bg-dark">
        <tr>
            <th> # </th>
            <th>Category Name</th>
            <th>Category Code</th>
            <th>Created By</th>
            <th>Added On</th>
        </tr>
    </thead>
    <tbody>
    <?php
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
                $where .= " AND id = '$category_id'";
            }

            if ($code_id != 0) {
                $where .= " AND id = '$code_id'";
            }

            if ($created_by != 0) {
                $where .= " AND created_by = '$created_by'";
            }

            if ($from_date != '' && $to_date != '') {
                $from_date_db = mysqli_real_escape_string($con, $from_date);
                $to_date_db = mysqli_real_escape_string($con, $to_date);
                $where .= " AND DATE(created_date) BETWEEN '$from_date_db' AND '$to_date_db'";
            } elseif ($from_date != '') {
                $from_date_db = mysqli_real_escape_string($con, $from_date);
                $where .= " AND DATE(created_date) >= '$from_date_db'";
            } elseif ($to_date != '') {
                $to_date_db = mysqli_real_escape_string($con, $to_date);
                $where .= " AND DATE(created_date) <= '$to_date_db'";
            }

            if ($searchall != '') {
                $searchall_db = mysqli_real_escape_string($con, $searchall);
                $where .= " AND (mastcategory_name LIKE '%$searchall_db%' OR mastcategory_code LIKE '%$searchall_db%')";
            }

            $test = "SELECT * FROM bidder_categorymaster $where ORDER BY id DESC";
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
                    ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo htmlspecialchars($mastcategory_name); ?></td>
                            <td><?php echo htmlspecialchars($mastcategory_code); ?></td>
                            <td><?php echo $created_bynm; ?></td>
                            <td><?php echo htmlspecialchars($created_date); ?></td>
                        </tr>
                    <?php
                    $i++;
                }
            } else {
                echo '<tr><td colspan="5"><center>No Record Found</center></td></tr>';
            }
        }
    ?>
    </tbody>
</table>