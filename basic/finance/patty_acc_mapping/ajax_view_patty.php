<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');


if(isset($_POST['patty_id'])) {
    $patty_id = mysqli_real_escape_string($con, $_POST['patty_id']);
    $no_of_times = mysqli_real_escape_string($con, $_POST['no_of_times']);


      $sql = "SELECT * FROM fin_patty_cash_approval 
            WHERE patty_id = '$patty_id' 
            AND no_of_times = '$no_of_times' 
            ORDER BY id DESC";
// echo $sql;exit;

    $result = mysqli_query($con, $sql);

    if(mysqli_num_rows($result) > 0) {
        echo '<table class="table table-sm table-bordered table-hover mb-0 shadow-sm">
                <thead class="bg-info text-white text-center">
                    <tr>
                        <th>Sl.No</th>
                        <th>Status</th>
                        <th>Action By</th>
                        <th>Date</th>
                        <th>Message</th>
                        <th>IP Address</th>
                        <th>HOCP Name</th>
                        <th>Operator Name</th>
                        <th>Max Transaction Limit</th>
                    </tr>
                </thead>
                <tbody>';
         $sl = 1;
        while($row = mysqli_fetch_object($result)) {
            $emp = getAllemployeedetails($con, $row->act_prsn);
            $date = date('d-m-Y H:i:s', strtotime($row->act_time)); // 
            //===============================================
            $operator_name = 'NA';
            if (!empty($row->acc_operator)) {
                $operatorIds = explode(',', $row->acc_operator);
                $operatorList = [];
                foreach ($operatorIds as $index => $empId) {
                    $empId = trim($empId);
                    if (!empty($empId)) {
                        $empDetails = getAllemployeedetails($con, $empId);
                        if (!empty($empDetails)) {
                            $operatorList[] = ($index + 1) . '. ' . $empDetails;
                        }
                    }
                }
                if (!empty($operatorList)) {
                    $operator_name = implode('<br>', $operatorList);
                }
            }
            //============================================
            $operator_name_acc = 'NA';
            if (!empty($row->oper_nam)) {
                $operIds = explode(',', $row->oper_nam);
                $operList = [];

                foreach ($operIds as $index => $empId) {
                    $empId = trim($empId);

                    if (!empty($empId)) {
                        $empDetails = getAllemployeedetails($con, $empId);

                        if (!empty($empDetails)) {
                            $operList[] = ($index + 1) . '. ' . $empDetails;
                        }
                    }
                }

                if (!empty($operList)) {
                    $operator_name_acc = implode('<br>', $operList);
                }
            }
            //==============================================
            //$operator_name = !empty($row->acc_operator) ? getAllemployeedetails($con, $row->acc_operator) : 'NA';

            echo "<tr>
                    <td>{$sl}</td>
                    <td><b>{$row->stage_remark}</b></td>
                    <td>{$emp}</td>
                    <td>{$date}</td>
                    <td>{$row->msg}</td>
                    <td><small>{$row->ip_add}</small></td>
                    <td>{$operator_name}</td>
                    <td>{$operator_name_acc}</td>
                    <td><small>{$row->max_limit}</small></td>
                  </tr>";
            $sl++;
        }
        echo '</tbody></table>';
    } else {
        echo "No history found.";
    }
}
?>