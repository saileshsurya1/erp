<?php
require_once('../../auth.php'); 
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Kolkata");

if (isset($_POST['edit_id']) && isset($_POST['unique_id'])) {
    $edit_id = $_POST['edit_id'];
    $unique_id = $_POST['unique_id'];

    // Display Roles and Responsibilities
    echo '<h4 class="border-bottom fw-bolder">Roles And Responsibility :</h4>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="bg-primary">
                        <tr>
                            <th>SL No</th>
                            <th>Work Description</th>
                            <th>No of Qty</th>
                            <th>Percentage %</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>';
    
    $sql_role = mysqli_query($con, "SELECT * FROM hr_emp_role_details WHERE unique_id='$unique_id' AND edit_id='$edit_id' ORDER BY id");
    $i = 1;
    while ($fetch_role = mysqli_fetch_object($sql_role)) {
        echo '<tr>
                <td>' . $i++ . '</td>
                <td>' . htmlspecialchars($fetch_role->work) . '</td>
                <td>' . htmlspecialchars($fetch_role->qty) . '</td>
                <td>' . htmlspecialchars($fetch_role->percentage) . '</td>
                <td>' . htmlspecialchars($fetch_role->role) . '</td>
              </tr>';
    }

    echo '      </tbody>
                </table>
            </div>';

    // Display Approval History
    echo '<h4 class="border-bottom fw-bolder">Approval History:</h4>
            <div class="table-responsive">
               <table class="table table-bordered">
                <thead class="bg-primary">
                    <tr>
                        <th style="width: 73px;">Sl.NO</th>
                        <th>Status</th>
                        <th>Action By</th>
                        <th>Date</th>
                        <th>Message</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>';
    
    $query_action = mysqli_query($con, "SELECT * FROM hr_emp_role_history WHERE unique_id='$unique_id' AND edit_id='$edit_id' ORDER BY id DESC");
    $i = 1;
    while ($fatch = mysqli_fetch_object($query_action)) {
        echo '<tr>
                <td>' . $i . '</td>
                <td class="text-warning2 fw-bolder">';
        
        switch ($fatch->app_status) {
            case 4:
                echo "Hold";
                break;
            case 6:
                echo "Reject";
                break;
            case 3:
                echo "Recheck Request";
                break;
            case 0:
                echo "Request Raised";
                break;
            default:
                echo htmlspecialchars($fatch->stage_remark);
                break;
        }

        echo '  </td>
                <td>';
        
        $empdetailsm = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id='" . $fatch->action_by . "'");
        if ($empdtlsm = mysqli_fetch_object($empdetailsm)) {
            echo htmlspecialchars($empdtlsm->fullname);
        }

        echo '  </td>
                <td>' . date('d-m-Y H:i:s', strtotime($fatch->created_on)) . '</td>
                <td>' . htmlspecialchars($fatch->msg) . '</td>
                <td>' . htmlspecialchars($fatch->ip_add) . '</td>
              </tr>';
        $i++;
    }

    echo '      </tbody>
            </table>
          </div>';
} else {
    echo 'Please provide a valid ID.';
}
?>
