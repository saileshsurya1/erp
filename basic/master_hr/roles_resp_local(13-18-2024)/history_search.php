<?php
require_once('../../auth.php'); 
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Kolkata");

if (isset($_POST['edit_id']) && isset($_POST['unique_id'])) {
    $edit_id = $_POST['edit_id'];
    $unique_id = $_POST['unique_id'];


     $query_his = mysqli_query($con, "SELECT x.*, x.id as x_id, p.pname, s.spname, o.organisation, d.dept_name, a.fullname as emp_name, b.fullname as c_by, u.unit_name 
    FROM hr_emp_role_editted x 
    INNER JOIN prj_project p ON x.prj_id = p.id 
    INNER JOIN prj_subproject s ON x.sub_prj = s.id 
    INNER JOIN prj_organisation o ON x.org_id = o.id 
    INNER JOIN mstr_emp a ON x.emp_id = a.id 
    INNER JOIN mstr_emp b ON x.created_by = b.id 
    INNER JOIN hr_department d ON x.dep_id = d.id 
    LEFT JOIN module_bsns_unit u ON x.bu_name = u.id 
    WHERE x.unique_id = '$unique_id' AND x.edit_id = '$edit_id' 
    ORDER BY x.id DESC");

$fetch_his = mysqli_fetch_object($query_his);

echo '<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
    <h4 class="border-bottom fw-bolder">Basic :</h4>
    <form name="form" method="post" class="forms-sample">
       <div class="form-row">
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
             <div class="form-group">
                <label for="arrear">Request By:</label>
                ' . $fetch_his->c_by . '                        
             </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
             <div class="form-group">
                <label for="arrear">EMP Name:</label>
                ' . $fetch_his->emp_name . '                        
             </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
             <div class="form-group">
                <label for="arrear">Unique ID:</label>
                ' . $fetch_his->unique_id . '                        
             </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
             <div class="form-group">
                <label for="arrear_cal">Department:</label>
                ' . $fetch_his->dept_name . '                         
             </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
             <div class="form-group">
                <label for="creator">Organization:</label>
                ' . $fetch_his->organisation . '                    
             </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
             <div class="form-group">
                <label for="creator">Project:</label>
                ' . $fetch_his->pname . '                    
             </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
             <div class="form-group">
                <label for="creator">Sub Project:</label>
                ' . $fetch_his->spname . '                       
             </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
             <div class="form-group">
                <label for="creator">Business Unit:</label>';
                if ($fetch_his->bu_name == 0) {
                    $bu_unit = "N/A"; 
                } else {
                    $bu_unit = $fetch_his->unit_name;
                } 
                echo $bu_unit;
                echo '</div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
             <div class="form-group">
                <label for="creator">Created On:</label>
                ' . date('d-m-Y H:i:s', strtotime($fetch_his->created_on)) . '
             </div>
          </div>
       </div>
       <div class="clearfix"></div>
    </form>
</div>';

    // Display Roles and Responsibilities
    echo '<h4 class="border-bottom fw-bolder">Roles And Responsibility :</h4>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="bg-dark">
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
                <thead class="bg-dark">
                    <tr>
                        <th>Sl.NO</th>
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
