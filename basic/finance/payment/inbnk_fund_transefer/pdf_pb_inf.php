<?php
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include('../../../approvalmatrixfunction.php');
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
// Start mPDF
$mpdf = new mPDF('c', '', 9, 'Calibri', 15, 15, 16, 16, 9, 9, 'P');
ob_start();

// Fetch filters from POST or GET
$query = isset($_POST['query']) ? $_POST['query'] : '';
if (empty($query)) {
    die("No query received!");
}
$tabName = $_POST['tabname'];
if (empty($tabName)) {
    die("No tab received!");
}
// Execute query
$sql = mysqli_query($con, $query);
if (!$sql) {
    die("SQL Error: " . mysqli_error($con) . " | Query: " . $query);
}
$total_data = mysqli_num_rows($sql);


?>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 5px;
        font-size: 10px;
        text-align: center;
    }

    th {
        background-color: #f2f2f2;
    }
</style>
<h3 style="text-align:center">Internal Fund Transfer Report</h3>
<table>
    <thead>
        <tr>
            <th>SN</th>
            <th>Request No</th>
            <th>From Project</th>
            <th>From Sub Project</th>
            <th>From Organization</th>
            <th>From Bank</th>
            <th>From Bank Account</th>
            <th>To Project</th>
            <th>To Sub Project</th>
            <th>To Organization</th>
            <th>To Bank</th>
            <th>To Bank Account</th>
            <th>Transfer Amount</th>
            <th>Responsible Person</th>
            <th>Created By</th>
            <th>Creation Date</th>
            <th>Payment Type</th>
            <th>Banking Status</th>
            <th>Banking Status Details</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($tabName == 'all') {
            if ($total_data > 0) {
                $url = "finance/payment/inbnk_fund_transefer/banking_approval_list.php";
                $menuid = getMenuById($con, $url);
                $i = 0;
                $mArray = [];
                $statement = mysqli_query($con, $query);
                if (!$statement) {
                    die("Error executing query: " . mysqli_error($con));
                }
                while ($fetch = mysqli_fetch_object($statement)) {
                    $stage_no = $fetch->banking_approval_stage; //stage no 
                    $stat = $fetch->banking_status;
                    $request_amount = $fetch->transfer_amt;
                    $gettable = 'internal_fund_bnk_aprvl_msg';
                    $colfield1 = 'request_id';
                    $colfield2 = 'stat_msg_by';
                    $colfield3 = 'req_status';
                    $stageColumnHistory = 'reqaprvstg';
                    $created_by = $fetch->created_by;
                    $dept_id = getdeptid($con, $created_by);
                    $project_id = $fetch->from_project_id;
                    $subproj_id = $fetch->from_sub_project_id;
                    $refid = $fetch->id;
                    $org_id = $fetch->from_org_id;
                    $approvar = checkbutton($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refid, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id);
                    $approverIds = explode(',', $approvar);
                    $sessionid = $_SESSION['ERP_SESS_ID'];
                    if (in_array($sessionid, $approverIds)) {
                        $from_project = !empty($fetch->from_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->from_project_id) : 'Not Available';
                        $to_project = !empty($fetch->to_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->to_project_id) : 'Not Available';
                        $from_subproject = !empty($fetch->from_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->from_sub_project_id) : 'Not Available';
                        $to_subproject = !empty($fetch->to_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->to_sub_project_id) : 'Not Available';
                        $from_organ_name = !empty($fetch->from_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->from_org_id) : 'Not Available';
                        $to_organ_name = !empty($fetch->to_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->to_org_id) : 'Not Available';
                        $from_bnk_acc = !empty($fetch->from_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->from_acc_name_id) : 'Not Available';
                        $to_bnk_acc = !empty($fetch->to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->to_acc_name_id) : 'Not Available';
                        $responsible_person = !empty($fetch->respose_person) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->respose_person) : 'Not Available';
                        $created_by = !empty($fetch->created_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->created_by) : 'Not Available';
                        $from_bnk = !empty($fetch->from_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->from_bank_name_id) : 'Not Available';
                        $to_bnk = !empty($fetch->to_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->to_bank_name_id) : 'Not Available';
                        $empid = $fetch->created_by;
                        $dt = $fetch->created_at;
                        $datefomat = getdateformat($con); //D-M-Y
                        $req_dts = date($datefomat, strtotime($dt));
                        $stat = $fetch->banking_status;
                        if ($stat == 0) {
                            $banking_status = "<span style='font-weight: bold; color: #0ebaa2;'>Not Reviewed</span>";
                        } else if ($stat == 1) {
                            $banking_status = "<span style='font-weight: bold; color: green;'>Approved</span>";
                        } else {
                            $banking_status = "<span style='font-weight: bold; color: red;'>Rejected</span>";
                        }
                        if ($stat == '0') {
                            $status = 'Pending';
                        } elseif ($stat != '1') {
                            $status = getstatus($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                        } elseif ($stat == '1') {
                            $status = 'Approved';
                        }
                        $deptid = getdeptid($con, $empid);
                        $stage_no = $fetch->banking_approval_stage;
                        $prjid = $fetch->from_project_id;
                        $sprjid = $fetch->from_sub_project_id;
                        $request_amount = $fetch->transfer_amt;
                        $dtlstable = "internal_fund_bnk_aprvl_msg"; // history table name
                        $dtlsrefidcol = "request_id"; // history table foreign key
                        $getfield_id = "stat_msg_by"; // history table approval id store feild
                        $dtlsstatuscol = "req_status"; // history table approval status
                        $tblid = "id"; // primary key of main table
                        $refid = $fetch->id;
                        $stageColumnHistory = "reqaprvstg";
                        $org_id = $fetch->from_org_id;
                        if($fetch->payment_type == '1'){
                            $payment_type = 'Urgent';
                        }else{
                            $payment_type = 'Normal'; 
                        }
                        if ($stat == 0 || $stat == 2) {
                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                        } else {
                            $data = statuswithother($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
                        }
                        $sPaRy = [
                            'sl' => $i,
                            'id' => $fetch->id,
                            'request_number' => $fetch->request_num,
                            'from_project' => $from_project,
                            'to_project' => $to_project,
                            'from_subproject' => $from_subproject,
                            'to_subproject' => $to_subproject,
                            'from_organ_name' => $from_organ_name,
                            'to_organ_name' => $to_organ_name,
                            'from_bnk' => $from_bnk,
                            'to_bnk' => $to_bnk,
                            'from_bnk_acc' => $from_bnk_acc,
                            'to_bnk_acc' => $to_bnk_acc,
                            'requested_amt' => $request_amount,
                            'responsible_person' => $responsible_person,
                            'created_by' => $created_by,
                            'created_date' => $req_dts,
                            'payment_type' => $payment_type,
                            'status' => $status,
                            'color' => $color,
                            'status_details' => $data
                        ];
                        $mArray[] = $sPaRy;
                        $i++;
                    }
                }
                // Generate output rows
                $total_data1 = count($mArray);
                for ($l = 0; $l < $total_data1; $l++) {
                    $sArray = $mArray[$l];
                    echo "<tr>";
                    echo "<td>" . ($l + 1) . "</td>";
                    echo "<td>{$sArray['request_number']}</td>";
                    echo "<td>{$sArray['from_project']}</td>";
                    echo "<td>{$sArray['from_subproject']}</td>";
                    echo "<td>{$sArray['from_organ_name']}</td>";
                    echo "<td>{$sArray['from_bnk']}</td>";
                    echo "<td>{$sArray['from_bnk_acc']}</td>";
                    echo "<td>{$sArray['to_project']}</td>";
                    echo "<td>{$sArray['to_subproject']}</td>";
                    echo "<td>{$sArray['to_organ_name']}</td>";
                    echo "<td>{$sArray['to_bnk']}</td>";
                    echo "<td>{$sArray['to_bnk_acc']}</td>";
                    echo "<td>{$sArray['requested_amt']}</td>";
                    echo "<td>{$sArray['responsible_person']}</td>";
                    echo "<td>{$sArray['created_by']}</td>";
                    echo "<td>{$sArray['created_date']}</td>";
                    echo "<td>{$sArray['payment_type']}</td>";
                    echo "<td>{$sArray['status']}</td>";
                    echo "<td>{$sArray['status_details']}</td>";
                    echo "</tr>";
                }
            }
        }
        ?>
    </tbody>
</table>
<?php
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$mpdf->WriteHTML($html);
$mpdf->Output('InternalFundTransfer.pdf', 'I');
exit;
?>