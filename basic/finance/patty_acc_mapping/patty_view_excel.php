<?php
ob_start(); // 
session_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('function.php');


$id = $_GET['id'];
$id = isset($_GET['id']) ? $_GET['id'] : 0;  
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
$remark             = !empty($fetch->remark) ? $fetch->remark : '';
$unique_id          = $fetch->unique_id?: 'NA';
$active_status      = ($fetch->active_status == '1') ? 'Active' : 'Deactive';

if ($fetch->acc_type == 1) {
    $acc_type = 'Bank';
} elseif ($fetch->acc_type == 2) {
    $acc_type = 'Working Capital';
} else {
    $acc_type = 'NA';
}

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

// Excel Header
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Patty_Cash_Account.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<html>
<head>
<meta charset="UTF-8">
<style>
body {
    font-family: Arial, sans-serif;
    font-size: 13px;
}

table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    margin-bottom: 12px;
}

td, th {
    border: 1px solid #999;
    padding: 6px;
    text-align: left;
    vertical-align: top;
    white-space: normal;
    word-break: break-word;
}

/* Main report title */
.main-title {
    background-color: #deece5ff;
    color: black;
    font-size: 16px;
    font-weight: bold;
    text-align: center;
    padding: 10px;
    border: 2px solid #176322;
    margin-bottom: 10px;
}

/* Section headers (Basic Details, Statement Details, etc.) */
.section-header {
    background-color: #c1eed5;
    color: #14532d;
    font-weight: bold;
    font-size: 14px;
    text-align: center;
    padding: 8px;
    border: 2px solid #176322;
}

/* Label cells */
.info-label {
    font-weight: bold;
    background-color: #f5f5f5;
    width: 180px;
}

/* Table column headers */
.table-header th {
    background-color: #e8e8e8;
    font-weight: bold;
    text-align: center;
}

/* Center alignment */
.text-center {
    text-align: center;
}
</style>
</head>
<body>
<table width="100%" border="1">
    <tr><td class="main-title" colspan="6">Petty Cash Account Details</td></tr>
</table>

<table>
  <tr>
    <td colspan="4" class="section-header">Basic Details</td>
  </tr>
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
        <td class="info-label">Created On</td><td style="mso-number-format:'\@';"><?php echo $created_on; ?></td>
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

<?php
$edit_version_count = (int)$fetch->edit_version;
if ($edit_version_count >= 1) {
    ?>
    <table width="100%">
        <tr>
            <td colspan="8" class="section-header" style="background-color: #c1eed5; border: 2px solid #176322; text-align: center; font-weight: bold;">Edit Trail</td>
        </tr>
    </table>
    <?php
    for ($v = 1; $v <= $edit_version_count; $v++) {
        $sql_edit = "SELECT eh.* FROM fin_patty_cash_edit_history eh 
                     WHERE eh.patty_id = '$id' AND eh.old_no_of_times = '$v' 
                     AND eh.old_appr_status = 1 ORDER BY eh.id DESC";
        $res_edit = mysqli_query($con, $sql_edit);

        if (mysqli_num_rows($res_edit) > 0) {
            echo '<table border="1" style="border-collapse: collapse; margin-top: 10px;">';
            echo '<tr><td colspan="8" style="background-color: #f0f0f0; font-weight: bold;">Update #'.$v.'</td></tr>';
            echo '<tr class="table-header" style="background-color: #e8e8e8; font-weight: bold;">
                    <th width="50">Sl. No</th>
                    <th>HOCP Name</th>
                    <th>Operator Name</th>
                    <th>Max Limit</th>
                    <th>Approved By</th>
                    <th>Created By</th>
                    <th>Created On</th>
                    <th>Remark</th>
                    <th>Status</th>
                  </tr>';
            
            $sl = 1;
            while ($edit = mysqli_fetch_object($res_edit)) {
                //======================================
                $e_operator = 'NA';
                if (!empty($edit->old_acc_operator_name)) {
                    $operatorIds = explode(',', $edit->old_acc_operator_name);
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
                    $e_operator = !empty($operatorList)? implode("<br>", $operatorList): 'NA';
                }
                //=====================================
                //================ ACCOUNT OPERATOR ====================
                $account_operator = 'NA';
                if (!empty($edit->old_acc_operator_name)) {
                    $operatorIds = explode(',', $edit->old_acc_operator_name);
                    $operatorList = [];
                    foreach ($operatorIds as $index => $empId) {
                        $empId = trim($empId);
                        if (!empty($empId)) {
                            $empName = getAllemployeedetails($con, $empId);
                            if (!empty($empName)) {
                                $operatorList[] = ($index + 1) . '. ' . strip_tags($empName);
                            }
                        }
                    }

                    $account_operator = !empty($operatorList)? implode('<br>', $operatorList): 'NA';
                }
                //======================================================
                //$e_operator = !empty($edit->old_acc_operator_name) ? getAllemployeedetails($con, $edit->old_acc_operator_name) : 'NA';
                $e_created_on = ($edit->old_created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i', strtotime($edit->old_created_on)) : 'NA';
                
                echo "<tr>
                        <td class='text-center'>$sl</td>
                        <td>$e_operator</td>
                        <td>$account_operator</td>
                        <td>$edit->old_maxtransit_limit</td>
                        <td>".getAllemployeedetails($con, $edit->old_approve_by)."</td>
                        <td>".getAllemployeedetails($con, $edit->old_created_by)."</td>
                        <td style=\"mso-number-format:'\@';\">$e_created_on</td>
                        <td>$edit->old_remark</td>
                        <td style='color: green; font-weight: bold;'>Approved</td>
                      </tr>";

                // Sub-Approval History nested inside the Revision
                $sql_appr = "SELECT * FROM fin_patty_cash_approval WHERE patty_id='$id' AND no_of_times='$v' ORDER BY id ASC";
                $res_appr = mysqli_query($con, $sql_appr);
                if (mysqli_num_rows($res_appr) > 0) {
                    echo '<tr>
                            <td colspan="1" style="border: none;"></td>
                            <td colspan="7" style="padding: 0;">
                                <table border="1" width="100%" style="border-collapse: collapse; background-color: #fafafa; margin: 5px 0;">
                                    <tr style="background-color: #f1f1f1;"><td colspan="6" style="font-size: 15px; font-weight: bold;">&nbsp;&nbsp;Approval Details for Update #'.$v.'</td></tr>
                                    <tr style="font-size: 11px; background-color: #eeeeee;">
                                        <th>Sl.No</th>
                                        <th>Status Stage</th>
                                        <th>Action By</th>
                                        <th>Date</th>
                                        <th>Message</th>
                                        <th>IP Address</th>
                                    </tr>';
                    $k = 1;
                    while ($appr = mysqli_fetch_object($res_appr)) {
                        $app_date = ($appr->act_time != '0000-00-00 00:00:00') ? date('d-m-Y H:i', strtotime($appr->act_time)) : 'NA';
                        echo "<tr style='font-size: 15px;'>
                                <td align='center'>$k</td>
                                <td>$appr->stage_remark</td>
                                <td>".getAllemployeedetails($con, $appr->act_prsn)."</td>
                                <td style=\"mso-number-format:'\@';\">$app_date</td>
                                <td>$appr->msg</td>
                                <td>$appr->ip_add</td>
                              </tr>";
                        $k++;
                    }
                    echo '</table></td></tr>';
                }
                $sl++;
            }
            echo '</table><br>';
        }
    }
}

// REJECT TRAIL SECTION
if ($fetch->patty_appr_status == 6) {
    //===========================================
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
    ?>
    <table width="100%" border="1" style="border-collapse: collapse;">
        <tr>
            <td colspan="8" class="section-header" style="background-color: #c1eed5; border: 2px solid #176322; text-align: center; font-weight: bold;">Reject Trail</td>
        </tr>
        <tr class="table-header" style="background-color: #eeeeee; font-weight: bold;">
            <th>Sl. No</th>
            <th>HOCP Name</th>
            <th>Operator Name</th>
            <th>Max Limit</th>
            <th>Approved By</th>
            <th>Created By</th>
            <th>Created On</th>
            <th>Remark</th>
            <th>Status</th>
        </tr>
        <tr>
            <td align="center">1</td>
            <td><?php echo $reject_operator; ?></td>
            <td><?php echo $reject_account_operator; ?></td>
            <td><?php echo $maxtransit_limit; ?></td>
            <td><?php echo getAllemployeedetails($con, $fetch->patty_approve_by); ?></td>
            <td><?php echo $createdby; ?></td>
            <td style="mso-number-format:'\@';"><?php echo $created_on; ?></td>
            <td><?php echo $remark; ?></td>
            <td style="color: #c62828; font-weight: bold;">Rejected</td>
        </tr>
    <?php 
    $rej_no = $fetch->no_of_times;
    $sql_rej = "SELECT * FROM fin_patty_cash_approval WHERE patty_id='$id' AND no_of_times='$rej_no' ORDER BY id ASC";
    $res_rej = mysqli_query($con, $sql_rej);
    if (mysqli_num_rows($res_rej) > 0) {
        ?>
        <tr>
            <td colspan="1" style="border: none;"></td>
            <td colspan="7">
                <table border="1" width="100%" style="border-collapse: collapse; background-color: #fff9f9;">
                    <tr style="background-color: #ffebee;"><td colspan="6" style="font-weight: bold;">&nbsp;&nbsp;Reject  Details</td></tr>
                    <tr style="background-color: #f5f5f5; font-size: 15px;">
                        <th>Sl.No</th>
                        <th>Stage</th>
                        <th>Action By</th>
                        <th>Date</th>
                        <th>Message</th>
                        <th>IP Address</th>
                    </tr>
        <?php
        $j = 1;
        while ($rapp = mysqli_fetch_object($res_rej)) {
            echo "<tr style='font-size: 11px;'>
                    <td align='center'>$j</td>
                    <td>$rapp->stage_remark</td>
                    <td>".getAllemployeedetails($con, $rapp->act_prsn)."</td>
                    <td style=\"mso-number-format:'\@';\">".date('d-m-Y H:i', strtotime($rapp->act_time))."</td>
                    <td>$rapp->msg</td>
                    <td>$rapp->ip_add</td>
                  </tr>";
            $j++;
        }
        ?>
                </table>
            </td>
        </tr>
        <?php
    }
    echo '</table><br>';
}
?>


<table border="1" class="action-table" style="border-collapse: collapse; font-family: Arial;" width="100%">
    <tr>
      <td colspan="8" class="section-header">All Action Trail</td>
    </tr>
    <thead>
        <tr class="table-header">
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
        $patty_id = $_GET['id'];
        
        $resqry = "SELECT * FROM fin_patty_cash_approval a LEFT JOIN fin_patty_cash p ON a.patty_id = p.id WHERE a.patty_id = '$id' ORDER BY a.id DESC";
        $resultapp = mysqli_query($con, $resqry);
        if (mysqli_num_rows($resultapp) == 0) {
            echo '<tr><td colspan="7" class="text-center">No record found</td></tr>';
        } else {
            $i = 1;
            while ($ftchappv = mysqli_fetch_object($resultapp)) {
                //===================hocp name ===================
                $acc_operator_display = 'Not Available';
                if (!empty($ftchappv->acc_operator)) {
                    $operatorIds = array_filter(array_map('trim', explode(',', $ftchappv->acc_operator)));
                    $operatorList = [];
                    $count = 1;
                    foreach ($operatorIds as $empId) {
                        if (!empty($empId)) {
                            $empDetails = getAllemployeedetails($con, $empId);
                            if (!empty($empDetails)) {
                                $operatorList[] = $count . '. ' . $empDetails;
                                $count++;
                            }
                        }
                    }
                    if (!empty($operatorList)) {
                        $acc_operator_display = implode('<br>', $operatorList);
                    }
                }
                //=======================================
                //=====================operter name==========================
                $operatorList = [];
                if (!empty($ftchappv->oper_nm)) {
                    $operatorIds = array_filter(array_map('trim', explode(',', $ftchappv->oper_nm)));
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
                $oper_nm_display = !empty($operatorList)? implode('<br>', $operatorList) : 'Not Available';
                //=======================================
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td class="text-warning2 fw-bolder">
                <?php echo $ftchappv->stage_remark; ?>
                </td>
                <td>
                <?php
                $action_by = !empty($ftchappv->act_prsn) ? getAllemployeedetails($con, $ftchappv->act_prsn) : "Not Available";
                echo $action_by;
                ?>
                </td>
                <td style="mso-number-format:'\@';">
                <?php echo (!empty($ftchappv->act_time) && $ftchappv->act_time != '0000-00-00')? date('d-m-Y H:i:s', strtotime($ftchappv->act_time)) : 'NA'; ?>
                </td>
                <td><?php echo $ftchappv->msg; ?></td>
                <td><?php echo $ftchappv->ip_add; ?></td>
                <td><?php echo $acc_operator_display; ?></td>
                <td><?php echo $oper_nm_display; ?></td>               
                <td><?php echo $ftchappv->max_limit; ?></td>

            </tr>
            <?php
            $i++;
            }
        }
        ?>
    </tbody>
</table>

<table border="1" class="action-table" style="border-collapse: collapse; font-family: Arial;" width="100%">
    <tr>
      <td colspan="5" class="section-header">Active Inactive Trail</td>
    </tr>
    <thead>
        <tr class="table-header">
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
                    <td style=\"mso-number-format:'\\@';\">{$action_time}</td>
                    <td>{$ip_address}</td>
                </tr>";
            $slno++;
        }
    } else {
        echo "<tr><td colspan='9' class='text-center'>No transaction details found.</td></tr>";
    }
    ?>
    </tbody>
</table>

</body>
</html>
<?php
exit; // <-- ADD EXIT
?>