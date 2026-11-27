<?php
ob_start();
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');
include_once('function.php');


$id      = $_GET['id'];
$id      = isset($_GET['id']) ? $_GET['id'] : 0; 
$pg_type = isset($_GET['pg_type']) ? $_GET['pg_type'] : ''; 

$result = mysqli_query($con, "SELECT x.*,
                                                x.id AS patty_id,
                                                o.organisation,
                                                p.pname,
                                                sp.spname,
                                                emp.fullname  AS createdby_name,
                                                oper.fullname AS opertor_name
                                            FROM fin_patty_cash AS x
                                            LEFT JOIN prj_organisation AS o 
                                                ON x.org_id = o.id
                                            LEFT JOIN prj_project AS p 
                                                ON x.prj_id = p.id
                                            LEFT JOIN prj_subproject AS sp 
                                                ON x.subprj_id = sp.id
                                            LEFT JOIN mstr_emp AS emp 
                                                ON emp.id = x.created_by
                                            LEFT JOIN mstr_emp AS oper 
                                                ON oper.id = x.acc_operator_name
                                            WHERE x.id = '$id'");
$fetch = mysqli_fetch_object($result);

$acc_name           = !empty($fetch->acc_name) ? $fetch->acc_name : '';
// $created_on         = ($fetch->created_on && $fetch->created_on != '0000-00-00') ? date('Y-m-d H:i:s', strtotime($fetch->created_on)): '';
$acc_number         = !empty($fetch->acc_number) ? $fetch->acc_number : '';
$bank_branch        = !empty($fetch->bank_branch) ? $fetch->bank_branch : '';
$organisation       = !empty($fetch->organisation) ? $fetch->organisation : '';
$pname              = !empty($fetch->pname) ? $fetch->pname : '';
$spname             = !empty($fetch->spname) ? $fetch->spname : '';
$unique_id          = $fetch->unique_id?: 'NA';
$patty_approve_by   = ($hist && !empty($hist->patty_approve_by))? getAllemployeedetails($con, $hist->patty_approve_by) : getAllemployeedetails($con, $fetch->patty_approve_by);
$active_status      = ($fetch->active_status == '1') ? 'Active' : 'Deactive';


$hist = null;   //
if ($fetch->patty_appr_status == 6) {
    $hist = getApprovedHistory($con, $fetch->patty_id);
}
//================================
$operatorIds = ($hist && !empty($hist->old_acc_operator_name))? $hist->old_acc_operator_name: $fetch->acc_operator_name;
$acc_operator_names = [];
foreach (explode(',', $operatorIds) as $empId) {
    $empId = trim($empId);
    if (!empty($empId)) {
        $empName = getAllemployeedetails($con, $empId);
        if ($empName) {
          $acc_operator_names[] = $empName;
        }
    }
}

// Numbering format
$acc_operator_name = '';
foreach ($acc_operator_names as $key => $name) {
    $acc_operator_name .= ($key + 1) . '. ' . $name . '<br>';
}
//========================================
//==============acount opertor ==========================
$operIds = ($hist && !empty($hist->old_oper_nm))  ? $hist->old_oper_nm : $fetch->oper_nm;                                                                                    
$oper_nm_list = [];
foreach (explode(',', $operIds) as $empId) {
    $empId = trim($empId);
    if (!empty($empId)) {
        $empName = getAllemployeedetails($con, $empId);
        if ($empName) {
            $oper_nm_list[] = $empName;
        }
    }
}
// Numbering format
$oper_nm_display = '';
foreach ($oper_nm_list as $key => $name) {
    $oper_nm_display .= ($key + 1) . '. ' . $name . '<br>';
}
//=========================================================
// $acc_operator_name = ($hist && !empty($hist->old_acc_operator_name))? getAllemployeedetails($con, $hist->old_acc_operator_name) : getAllemployeedetails($con, $fetch->acc_operator_name);
$maxtransit_limit  = ($hist && !empty($hist->old_maxtransit_limit))? $hist->old_maxtransit_limit : $fetch->maxtransit_limit;
$createdby         = ($hist && !empty($hist->old_created_by))? getAllemployeedetails($con, $hist->old_created_by) : getAllemployeedetails($con, $fetch->created_by);
$created_on        = ($hist && !empty($hist->old_created_on)) ? date('d-m-Y H:i:s', strtotime($hist->old_created_on)) : date('d-m-Y H:i:s', strtotime($fetch->created_on));
$remark            = ($hist && !empty($hist->old_remark))? $hist->old_remark : $fetch->remark;

$edit_version_count = (int)$fetch->edit_version;
$isRejected         = ($fetch->patty_appr_status == 6); 


if ($fetch->acc_type == 1) {
    $acc_type = 'Bank';
} elseif ($fetch->acc_type == 2) {
    $acc_type = 'Working Capital';
} else {
    $acc_type = 'NA';
}

/**************  MPDF SETUP **************/
$mpdf = new mPDF(
    'c',       
    'A4-L',    
    10,        
    'Arial',   
    8,         
    8,         
    12,        
    12,        
    3,         
    3,         
    'L'
);

// HEADER
$mpdf->SetHTMLHeader('
    <h2 align="center" style="color:green; font-family:Arial;">Petty Cash Account Deatils</h2>
');

// FOOTER
$mpdf->setFooter('{PAGENO}');

// WATERMARK
$mpdf->SetWatermarkImage("../123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;

?>
<html>
<head>
<style>
    body {
        font-family: Arial;
        font-size: 10px;
    }

    table {
        border-collapse: collapse;
        width: 100%;
        margin-bottom: 10px;
    }

    th, td {
        padding: 6px;
        text-align: left;
        vertical-align: top;
    }

    .info-table {
        width: 100%;
        border: 1px solid #ddd;
        margin-bottom: 15px;
    }

    .info-table td {
        border: 1px solid #ddd;
        padding: 6px 10px;
    }

    .info-label {
        font-weight: bold;
        width: 180px;
        background-color: #f5f5f5;
    }

    .category-header {
        background-color: #d3f3d6ff;
        color: green;
        padding: 7px 20px;
        font-size: 15px;
        font-weight: bold;
        margin-top: 8px;
        margin-bottom: 5px;
        border-left: 3px solid #176322ff;
        border-right: 3px solid #176322ff;
    }

    .data-table {
        width: 100%;
        border: 1px solid #ddd;
        margin-bottom: 15px;
    }

    .data-table th {
        background-color: #e8e8e8;
        border: 1px solid #ccc;
        padding: 6px;
        font-size: 10px;
        font-weight: bold;
    }

    .data-table td {
        border: 1px solid #ddd;
        padding: 6px;
        font-size: 10px;
    }

    .data-row {
        background-color: #fafafa;
    }

    .data-row:nth-child(even) {
        background-color: #ffffff;
    }

    .text-center {
        text-align: center;
    }
    
</style>
</head>
<body>

<!-- Basic Details Section -->
<div class="category-header">Basic Details</div>
<table class="info-table">
    <tr>
        <td class="info-label">Account Number</td><td><?php echo $acc_number; ?></td>
        <td class="info-label">Account Name</td><td><?php echo $acc_name; ?></td>
    </tr>
    <tr>
        <td class="info-label">Bank & Branch</td><td><?php echo $bank_branch; ?></td>
        <td class="info-label">Organisation</td><td><?php echo $organisation; ?></td>
    </tr>
    <!-- <tr>
        <td class="info-label">Project</td><td><?php // echo $pname; ?></td>
        <td class="info-label">Sub Project</td><td><?php // echo $spname; ?></td>
    </tr> -->
    <tr>
        <td class="info-label">Account Type</td><td><?php echo $acc_type; ?></td>
        <td class="info-label">Max Transaction Limit (For One Req):</td><td><?php echo $maxtransit_limit; ?></td>
    </tr>
    <tr>
        <td class="info-label">HOCP Name</td><td><?php echo $acc_operator_name; ?></td>
        <td class="info-label">Account Operator Name:</td><td><?php echo $oper_nm_display; ?></td> 
    </tr>
    <tr>
        <td class="info-label">Created On</td><td><?php echo $created_on; ?></td>
        <td class="info-label">Created By</td><td><?php echo $createdby; ?></td>
        
    </tr>
    <tr>
        <td class="info-label">Unique Id</td><td><?php echo $unique_id; ?></td>
        <td class="info-label">Remark</td><td><?php echo $remark; ?></td>
    </tr>
    <tr>
        <td class="info-label">Status</td><td><?php echo $active_status; ?></td>
    </tr>
</table>


<!-- Edit Trail Section -->
<?php
$edit_version_count = (int)$fetch->edit_version;
if ($edit_version_count >= 1) {
    echo '<div class="category-header">Edit Trails</div>';
    for ($v = 1; $v <= $edit_version_count; $v++) {
        $sql_edit = "SELECT eh.* FROM fin_patty_cash_edit_history eh 
                     WHERE eh.patty_id = '$id' AND eh.old_no_of_times = '$v' 
                     AND eh.old_appr_status = 1 ORDER BY eh.id DESC";
        $res_edit = mysqli_query($con, $sql_edit);

        if (mysqli_num_rows($res_edit) > 0) {
            // Container to keep Revision + History together
            echo '<div class="trail-container">';
            echo "<p style='font-weight:bold; margin-bottom:2px;'>Update #$v</p>";
            echo '<table class="data-table">
                    <thead>
                        <tr>
                            <th width="5%">Sl. No</th>
                            <th>HOCP Name</th>
                            <th>Operator Name</th>
                            <th width="10%">Max Limit</th>
                            <th>Approved By</th>
                            <th>Created By</th>
                            <th>Created On</th>
                            <th>Remark</th>
                            <th width="10%">Status</th>
                        </tr>
                    </thead>
                    <tbody>';
           
            while ($edit = mysqli_fetch_object($res_edit)) {
                $sl = 1;
                //================HOCP====================
                $e_operator = 'NA';
                if (!empty($edit->old_acc_operator_name)) {
                    $operatorIds = explode(',', $edit->old_acc_operator_name);
                    $operatorList = [];
                    foreach ($operatorIds as $index => $empId) {
                        $empId = trim($empId);
                        if (!empty($empId)) {
                            $empDetails = getAllemployeedetails($con, $empId);
                            if ($empDetails) {
                                $operatorList[] = ($index + 1) . '. ' . strip_tags($empDetails);
                            }
                        }
                    }
                    $e_operator = !empty($operatorList)? implode('<br>', $operatorList): 'NA';
                }
                //=====================================
                //================ ACCOUNT OPERATOR ====================
                 $old_acc_operator = 'NA';
                    if (!empty($edit->old_oper_nm)) {
                    $operatorIds = explode(',', $edit->old_oper_nm);
                    $operatorList = [];

                    foreach ($operatorIds as $index => $empId) {
                        $empId = trim($empId);
                        if (!empty($empId)) {
                            $empDetails = getAllemployeedetails($con, $empId);
                            if ($empDetails) {
                                $operatorList[] = ($index + 1) . '. ' . $empDetails;
                            }
                        }
                    }
                    if (!empty($operatorList)) {
                        $old_acc_operator = implode('<br>', $operatorList);
                    }
                    }
                //======================================================
                // $e_operator = !empty($edit->old_acc_operator_name) ? getAllemployeedetails($con, $edit->old_acc_operator_name) : 'NA';
                $e_created_on = ($edit->old_created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i', strtotime($edit->old_created_on)) : 'NA';
                
                echo "<tr>
                        <td class='text-center'>$sl</td>
                        <td>$e_operator</td>
                        <td>$old_acc_operator</td>
                        <td>$edit->old_maxtransit_limit</td>
                        <td>".getAllemployeedetails($con, $edit->old_approve_by)."</td>
                        <td>".getAllemployeedetails($con, $edit->old_created_by)."</td>
                        <td>$e_created_on</td>
                        <td>$edit->old_remark</td>
                        <td class='status-approved'>Approved</td>
                      </tr>";

                // Sub-Approval History
                $sql_appr = "SELECT * FROM fin_patty_cash_approval WHERE patty_id='$id' AND no_of_times='$v' ORDER BY id ASC";
                $res_appr = mysqli_query($con, $sql_appr);
                if (mysqli_num_rows($res_appr) > 0) {
                    echo '<tr><td colspan="8" style="background:#fcfcfc;">
                            <table class="nested-table">
                                <thead>
                                    <tr>
                                        <th width="5%">Sl.No</th>
                                        <th>Status</th>
                                        <th>Action By</th>
                                        <th>Date</th>
                                        <th>Message</th>
                                        <th>IP Address</th>
                                    </tr>
                                </thead>
                                <tbody>';
                    $k = 1;
                    while ($appr = mysqli_fetch_object($res_appr)) {
                       
                        $appr_date = ($appr->act_time != '0000-00-00 00:00:00') ? date('d-m-Y H:i', strtotime($appr->act_time)) : 'NA';
                        echo "<tr>
                                <td class='text-center'>{$k}</td>
                                <td>$appr->stage_remark</td>
                                <td>".getAllemployeedetails($con, $appr->act_prsn)."</td>
                                <td>$appr_date</td>
                                <td>$appr->msg</td>
                                <td>$appr->ip_add</td>
                              </tr>";
                        $k++;
                    }
                    
                    echo '</tbody></table></td></tr>';
                }
                $sl++;
            }
            echo '</tbody></table>';
            echo '</div>'; // End trail-container
        }
    }
}

// REJECT TRAIL
if ($fetch->patty_appr_status == 6) {
    //==========================================
    // Multiple HOCP Names
    $reject_operator = 'NA';
    if (!empty($fetch->acc_operator_name)) {
        $operatorIds = explode(',', $fetch->acc_operator_name);
        $operatorList = [];

        foreach ($operatorIds as $index => $empId) {
            $empId = trim($empId);

            if (!empty($empId)) {
                $empDetails = getAllemployeedetails($con, $empId);

                if ($empDetails) {
                    $operatorList[] = ($index + 1) . '. ' . strip_tags($empDetails);
                }
            }
        }

        if (!empty($operatorList)) {
            $reject_operator = implode('<br>', $operatorList);
        }
    }
    //========================================
    //================ ACCOUNT OPERATOR ==================
    $reject_account_operator = 'NA';
    if (!empty($fetch->oper_nm)) {
        $operatorIds = explode(',', $fetch->oper_nm);
        $operatorList = [];
        foreach ($operatorIds as $index => $empId) {
            $empId = trim($empId);
            if (!empty($empId)) {
                $empDetails = getAllemployeedetails($con, $empId);
                if ($empDetails) {
                    $operatorList[] = ($index + 1) . '. ' . strip_tags($empDetails);
                }
            }
        }
        if (!empty($operatorList)) {
            $reject_account_operator = implode('<br>', $operatorList);
        }
    }
    //====================================================

    echo '<div class="trail-container">';
    echo '<div class="category-header" style="background-color:#ffebee; color:#c62828; border-left-color:#c62828;">Reject Trail</div>';
    echo '<table class="data-table">
            <thead>
                <tr>
                    <th width="5%">Sl. No</th>
                    <th>HOCP Name</th>
                    <th>Operator Name</th>
                    <th width="10%">Max Limit</th>
                    <th>Approved By</th>
                    <th>Created By</th>
                    <th>Created On</th>
                    <th>Remark</th>
                    <th width="10%">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td>'.$reject_operator.'</td>
                    <td>'.$reject_account_operator.'</td>
                    <td>'.$maxtransit_limit.'</td>
                    <td>'.$patty_approve_by.'</td>
                    <td>'.$createdby.'</td>
                    <td>'.$created_on.'</td>
                    <td>'.$remark.'</td>
                    <td class="status-rejected">Rejected</td>
                </tr>';
    
    $rej_no = $fetch->no_of_times;
    $sql_rej = "SELECT * FROM fin_patty_cash_approval WHERE patty_id='$id' AND no_of_times='$rej_no' ORDER BY id ASC";
    $res_rej = mysqli_query($con, $sql_rej);
    if (mysqli_num_rows($res_rej) > 0) {
        echo '<tr><td colspan="8">
                <table class="nested-table">
                    <tr>
                    <th>Sl.No</th>
                    <th>Stage</th>
                    <th>Action By</th>
                    <th>Date</th>
                    <th>Message</th></tr>
                    <th>IP Address</th>';
        $j = 1;  
        while ($rapp = mysqli_fetch_object($res_rej)) { 
                            
            echo "<tr>
                    <td class='text-center'>{$j}</td>
                    <td>$rapp->stage_remark</td>
                    <td>".getAllemployeedetails($con, $rapp->act_prsn)."</td>
                    <td>".date('d-m-Y H:i', strtotime($rapp->act_time))."</td>
                    <td>$rapp->msg</td>
                    <td>$rapp->ip_add</td>
                  </tr>";
             $j++;
        }
        
        echo '</table></td></tr>';
    }
    echo '</tbody></table>';
    echo '</div>'; // End trail-container
}
?>

<!-- Action Message Section -->
<div class="category-header">All Action Trail</div>
<table class="data-table">
    <thead>
        <tr>
            <th>Sl. NO</th>
            <th>Status</th>
            <th>Action By</th>
            <th>Date</th>
            <th>Message</th>
            <th>IP Address</th>
            <th>HOCP Name</th>
            <th>Operator Name</th>
            <th>Max Transaction Limit </th>
        </tr>
    </thead>
    <tbody>
        <?php
        $resqry = "SELECT * FROM fin_patty_cash_approval a LEFT JOIN fin_patty_cash p ON a.patty_id = p.id WHERE a.patty_id = '$id' ORDER BY a.id DESC";
        $resultapp = mysqli_query($con, $resqry);
        if (mysqli_num_rows($resultapp) == 0) {
            echo '<tr><td colspan="8" class="text-center">No record found</td></tr>';
        } else {
            $i = 1;
            while ($ftchappv = mysqli_fetch_object($resultapp)) {
                $splyqr            = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftchappv->act_prsn' and `status`='1' ");
                $fthst             = mysqli_fetch_object($splyqr);
                $action_by         = !empty($ftchappv->act_prsn)? getAllemployeedetails($con, $ftchappv->act_prsn): "Not Available";
                $act_time          = (!empty($ftchappv->act_time) && $ftchappv->act_time != '0000-00-00') ? date('d-m-Y H:i:s', strtotime($ftchappv->act_time)) : 'NA';
                // $acc_operator_name = !empty($ftchappv->acc_operator)? getAllemployeedetails($con, $ftchappv->acc_operator): "Not Available";
                //===============================================
                $appr_operator = 'NA';
                if (!empty($ftchappv->acc_operator)) {
                    $operatorIds = explode(',', $ftchappv->acc_operator);
                    $operatorList = [];
                    foreach ($operatorIds as $index => $empId) {
                        $empId = trim($empId);
                        if (!empty($empId)) {
                            $empDetails = getAllemployeedetails($con, $empId);
                            if ($empDetails) {
                                $operatorList[] = ($index + 1) . '. ' . strip_tags($empDetails);
                            }
                        }
                    }
                    $appr_operator = !empty($operatorList) ? implode('<br>', $operatorList): 'NA';
                }       
                //============================================
                $operatorList = [];
                if (!empty($ftchappv->oper_nam)) {
                    $operatorIds = array_filter(array_map('trim', explode(',', $ftchappv->oper_nam)));
                    $count = 1;
                    foreach ($operatorIds as $empId) {
                        if (!empty($empId)) {
                            $empName = getAllemployeedetails($con, $empId);
                            if (!empty($empName)) {
                                $operatorList[] = $count . '. ' . $empName;
                                $count++;
                            }
                        }
                    }
                }
                $oper_nm_display = !empty($operatorList) ? implode('<br>', $operatorList) : 'Not Available';
                //=======================================
                
                echo "<tr class='data-row'>
                    <td class='text-center'>{$i}</td>
                    <td>{$ftchappv->stage_remark}</td>
                    <td>{$action_by}</td>
                    <td>{$act_time}</td>
                    <td>{$ftchappv->msg}</td>
                    <td>{$ftchappv->ip_add}</td>
                    <td>{$appr_operator}</td>
                    <td>{$oper_nm_display}</td>
                    <td>{$ftchappv->max_limit}</td>
                </tr>";
                $i++;
            }
        }
        ?>
    </tbody>
</table>

<!-- Modification History Section -->
<div class="category-header">Active Inactive Trail</div>
<table class="data-table">
    <thead>
        <tr>
            <th>Sl. No</th>                                   
            <th>Status</th>
            <th>Modified By</th>
            <th>Modified On</th>
            <th>IP Address</th>  
        </tr>
    </thead>
    <tbody>
    <?php                   
    $sql_details = "SELECT * FROM fin_pattycash_status_histry  WHERE patty_id = '$id'";                  
    $result_details = mysqli_query($con, $sql_details);

    if (mysqli_num_rows($result_details) > 0) {
        $slno = 1;
        while ($row = mysqli_fetch_object($result_details)) {
            $action_time    = (!empty($row->action_time) && $row->action_time !== '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->action_time)) : 'NA';
            $action_by      = !empty($row->action_by)? getAllemployeedetails($con, $row->action_by): "Not Available";
            $account_number = !empty($row->account_number) ? $row->account_number : 'NA';
            $ip_address     = !empty($row->ip_address) ? $row->ip_address : 'NA';
            if ($row->active_status == 1) {
                $active_status = 'Active';
            } elseif ($row->active_status == 0) {
                $active_status = 'Deactive';
            } else {
                $active_status = 'NA';
            }

            
            echo "<tr>
                    <td>{$slno}</td>                  
                    <td>{$active_status}</td>
                    <td>{$action_by}</td>
                    <td>{$action_time}</td>
                    <td>{$ip_address}</td>
                </tr>";
            $slno++;
        }
    } else {
        echo "<tr><td colspan='5' class='text-center'>No transaction details found.</td></tr>";
    }
    ?>
    </tbody>
</table>


</body>
</html>
<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Patty_Cash_Account.pdf', 'D'); 

exit;
?>