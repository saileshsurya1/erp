<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('function.php');
if (session_id() == "") {
    session_start();
}
$sessionid     = $_SESSION['ERP_SESS_ID'];
$query         = $_POST['query'];
$tab           = $_POST['tab'];
$pending_count = $_POST['pending_count'];
$statement     = mysqli_query($con, $query);
$total_data    = mysqli_num_rows($statement);
$mpdf          = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h4 align="center">Ledger Linking Approval</h4>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();
?>
<style>
    h4 {
        color: darkred;
    }


    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
    }

    th {
        background-color: #b0ccc9ff;
    }
</style>

<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table border="1">
                <thead>
                    <tr>
                        <th>Sl No</th>
                        <th>Request No</th>
                        <th>Company Name</th>
                        <th>PAN / TAN</th>
                        <th>PAN / TAN No</th>
                        <th>GST Treatment</th>
                        <th>GST No</th>
                        <th>Place of Business</th>
                        <th>Contact Person</th>
                        <th>Contact Number</th>
                        <th>Designation</th>
                        <th>Owner / Director / CEO</th>
                        <th>Contact Number</th>
                        <th>From Where</th>
                        <th>Created By</th>
                        <th>Created On</th>
                        <th>Status</th>
                        <th>Status Details</th>
                        <th>Stage Remark</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    function getRowData($con, $fetch, $sessionid, $isPending)
                    {
                        $req_no          = safe($fetch->req_no);
                        $comp_name       = safe($fetch->comp_name);
                        $pan_tan         = ($fetch->pan_tan == 0) ? "PAN" : "TAN";

                        $pan_tan_no      = safe($fetch->pan_tan_no);
                        $pan_tan_exists  = checkPanTanExists($con, $fetch->pan_tan_no);
                        $pan_tan_color   = ($pan_tan_exists == 1) ? 'color:red;' : '';

                        $gst_treat       = safe($fetch->gst_treat);
                        $gst_no          = safe($fetch->gst_no);

                        $biz_place       = safe($fetch->biz_place);
                        $cont_person     = safe($fetch->cont_person);
                        $conn_no         = safe($fetch->conn_no);

                        $desig           = safe($fetch->desig);
                        $owner_type      = safe($fetch->owner_type);
                        $cont_no         = safe($fetch->cont_no);

                        $org_id          = safe($fetch->org_id);
                        $prj_id          = safe($fetch->prj_id);
                        $subprj_id       = safe($fetch->subprj_id);

                        $from_where      = safe($fetch->from_where);
                        $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1);

                        $created_on      = !empty($fetch->created_on)
                            ? date("d-m-Y H:i:s", strtotime($fetch->created_on))
                            : 'Not Available';

                        $table     = 'fin_ledger_linking_history';
                        $fieldname = 'parent_id';
                        $refid     = $fetch->id;
                        $getfield  = "sts_remark";
                        $statuscol = 'status';
                        /* function to get status */
                        $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

                        $url            = "finance/Ledger_Linking/ledger_linking_approval.php";
                        $menuid         = getMenuById($con, $url);
                        $stage_no       = $fetch->stage;
                        $stat           = $fetch->status;
                        $empid          = $fetch->created_by;
                        $deptid         = getdeptid($con, $empid);
                        $request_amount = '';
                        $getfield_id    = 'approve_by';
                        $tblid          = 'id';
                        $stage_nm       = "stage";

                        $group_id_name  = 'group_id';
                        $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                        $groupid        = getDbResult($con, $group_id_name, $table, $where);
                        $maintable      = 'fin_ledger_linking';
                        $maintbl_status = $statuscol;
                        $maintbl_stage  = $stage_nm;

                        if ($stat == 0 || $stat == 2) {
                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
                        } else {
                            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                        }

                        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

                        // Approver handling
                        $approverarray = [];
                        $approver = getapprover($con, $menuid, $stage_no, $stat, $org_id, $prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id, $group_id_name, $groupid);
                        if (strpos($approver, ',') !== false) {
                            $approverarray = array_map('trim', explode(',', $approver));
                        } else {
                            $approverarray = [$approver];
                        }
                        // echo $session_id."     ";
                        // When isPending is true or ispending == 'pending', session_id must be in approverarray
                        if ($isPending && !in_array($sessionid, $approverarray)) {
                            return null;
                        } else {
                            return [
                                'req_no'        => htmlspecialchars($req_no),
                                'comp_name'     => htmlspecialchars($comp_name),
                                'pan_tan'       => htmlspecialchars($pan_tan),
                                'pan_tan_no'    => htmlspecialchars($pan_tan_no),
                                'gst_treat'     => htmlspecialchars($gst_treat),
                                'gst_no'        => htmlspecialchars($gst_no),
                                'biz_place'     => htmlspecialchars($biz_place),
                                'cont_person'   => htmlspecialchars($cont_person),
                                'conn_no'       => htmlspecialchars($conn_no),
                                'desig'         => htmlspecialchars($desig),
                                'owner_type'    => htmlspecialchars($owner_type),
                                'cont_no'       => htmlspecialchars($cont_no),
                                'from_where'    => htmlspecialchars($from_where),
                                'created_by'    => htmlspecialchars($created_by_name),
                                'created_on'    => $created_on,
                                'status'        => $status,
                                'data'          => $data,
                                'remark'        => $stageremark
                            ];
                        }
                    }

                    $rows = [];
                    $isPending = ($tab == "pending");
                    if ($total_data > 0) {
                        while ($fetch = mysqli_fetch_object($statement)) {
                            $row = getRowData($con, $fetch, $sessionid, $isPending);
                            if ($row) $rows[] = $row;
                        }
                    }
                    // print_r($rows);exit;
                    $output = '';
                    if (count($rows) > 0) {
                        $j = $start + 1;
                        foreach ($rows as $fetch_data) {
                            echo "<tr class='text-center'>
                        <td>{$j}</td>
                        <td>{$fetch_data['req_no']}</td>
                        <td>{$fetch_data['comp_name']}</td>
                        <td>{$fetch_data['pan_tan']}</td>
                        <td>{$fetch_data['pan_tan_no']}</td>
                        <td>{$fetch_data['gst_treat']}</td>
                        <td>{$fetch_data['gst_no']}</td>
                        <td>{$fetch_data['biz_place']}</td>
                        <td>{$fetch_data['cont_person']}</td>
                        <td>{$fetch_data['conn_no']}</td>
                        <td>{$fetch_data['desig']}</td>
                        <td>{$fetch_data['owner_type']}</td>
                        <td>{$fetch_data['cont_no']}</td>
                        <td>{$fetch_data['from_where']}</td>
                        <td>{$fetch_data['created_by']}</td>
                        <td>{$fetch_data['created_on']}</td>
                        <td>{$fetch_data['status']}</td>
                        <td>{$fetch_data['data']}</td>
                        <td>{$fetch_data['remark']}</td>
                    </tr>";
                            $j++;
                        }
                    } else {
                        echo "<tr><td class='text-center' colspan='19' style='color:red;'>No Records Found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('ledger_linking_approval_' . date("dmYHis") . '.pdf', 'D');
exit();
?>