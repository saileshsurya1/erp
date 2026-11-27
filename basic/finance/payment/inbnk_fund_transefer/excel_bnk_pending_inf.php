<?php
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
?>
<?php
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
//$sessionid = '520';
$filename = 'bankPendingInternalFundTransfer.csv';
$file = fopen($filename, 'w');
$column_headers = array("SN", "Request No", "From Project", "From Sub Project", "From Organization", "From Bank", "From Bank Account", "To Project", "To Sub Project", "To Organization", "To Bank", "To Bank Account", "Transfer Amount", "Responsible Person", "Created By", "Creation Date", "Status", "Status Details");
fputcsv($file, $column_headers);
$pageName = $_POST['pageName'];
$_SESSION['pgNum'] = $page;
$query = $_POST['query'];
$tabName = $_POST['tabName'];
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$excel_data = "";
if ($pageName == "InternalFundTransferExl") {
    if ($tabName == 'all') {
        if ($total_data > 0) {
            $url = "finance/payment/inbnk_fund_transefer/banking_approval_list.php";
            $menuid = getMenuById($con, $url);
            $i = 1;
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
                        'status' => $status,
                        'color' => $color,
                        'status_details' => $data
                    ];
                    $mArray[] = $sPaRy;
                    $i++;
                }
            }
            // Generate output rows
            $total_data = count($mArray);
            for ($i = 0; $i < $total_data; $i++) {
                $sArray = $mArray[$i];
                $excel_data = array($i + 1, $sArray['request_number'], $sArray['from_project'], $sArray['from_subproject'], $sArray['from_organ_name'], $sArray['from_bnk'],$sArray['from_bnk_acc'], $sArray['to_project'], $sArray['to_subproject'], $sArray['to_organ_name'],$sArray['to_bnk'], $sArray['to_bnk_acc'], $sArray['requested_amt'], $sArray['responsible_person'], $sArray['created_by'], $sArray['created_date'], $sArray['status'], $sArray['status_details']);
                fputcsv($file, $excel_data);
            }
        }
    }
}
fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
unlink($filename);
exit();
