<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');
if (session_id() == "") {
    session_start();
}

$session_id    = $_SESSION['ERP_SESS_ID'];
$query         = $_POST['query'];
$tab           = $_POST['tab'];
$pageName      = $_POST['pageName'];
$type          = $_POST['type'];
$type_text     = $_POST['typeText'];
$pending_count = $_POST['pending_count'];
$statement     = mysqli_query($con, $query);
$total_data    = mysqli_num_rows($statement);

$mpdf          = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h4 align="center">Creditor ' . $type_text . ' Invoice</h4>');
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
                        <th>Sl No.</th>
                        <th>Request No</th>
                        <th>Type</th>
                        <th>Company Name</th>
                        <th>Contact Person</th>
                        <th>Work Phone</th>
                        <th>GST Treatment</th>
                        <th>GSTIN / UIN</th>
                        <th>PAN / TAN</th>
                        <th>Created By</th>
                        <th>Created On</th>
                        <th>Status</th>
                        <th>Status Details</th>
                        <th>Stage Remark</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    function getRowDataPending($con, $fetch, $session_id, $tab, $type)
                    {
                        $req_no           = $fetch->req_no;
                        $subtype_name     = $fetch->subtype_name ?? 'Not Available';
                        $company_name     = $fetch->company_name ?? 'Not Available';
                        $contact_person   = !empty($fetch->contact_person) ? $fetch->contact_person : 'Not Available';
                        $contact_number   = !empty($fetch->contact_number) ? $fetch->contact_number : 'Not Available';
                        $gst_treatment    = !empty($fetch->gst_treatment) ? $fetch->gst_treatment : 'Not Available';
                        $gstin_number     = !empty($fetch->gstin_number) ? $fetch->gstin_number : 'Not Available';
                        $created_by_name  = getAllemployeedetails($con, $fetch->created_by, 1);
                        $created_on       = date("d-m-Y H:i:s", strtotime($fetch->created_on));
                        if (!empty($fetch->pan)) {
                            $pan_tan       = "PAN : ";
                            $pan_tan_list  = $fetch->pan;
                        } else {
                            $pan_tan       = "TAN : ";
                            $pan_tan_list  = $fetch->tan;
                        }
                        $company_name     = $company_name . ($fetch->gstin_number || $pan_tan_list ? "(" : "") . ($fetch->gstin_number ? "GSTIN / UIN : " . $fetch->gstin_number . "," : "") . ($pan_tan_list ? $pan_tan . $pan_tan_list : "") . ($fetch->gstin_number || $pan_tan_list ? ")" : "");
                        $table     = 'fin_creditor_blacklisting_history';
                        $fieldname = 'parent_id';
                        $refid     = $fetch->id;
                        $getfield  = "sts_remark";
                        $statuscol = 'status';
                        /* function to get status */
                        $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

                        $url            = "master_fin/Manage_Creditor_Blacklisting/pending_creditor_blacklisting.php?type=" . $type;
                        $menuid         = getMenuById($con, $url);
                        $stage_no       = $fetch->stage_no;
                        $stat           = $fetch->apv_status;
                        $org_id         = $fetch->org_id;
                        $prj_id         = $fetch->prj_id;
                        $subprj_id      = $fetch->subprj_id;
                        $empid          = $fetch->created_by;
                        $deptid         = getdeptid($con, $empid);
                        $request_amount = '';
                        $getfield_id    = 'approve_by';
                        $tblid          = 'id';
                        $stage_nm       = "stage";
                        $group_id_name  = 'group_id';
                        $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                        $groupid        = getDbResult($con, 'group_id', $table, $where);
                        $maintable      = 'fin_creditor_blacklisting';
                        $maintbl_status = 'apv_status';
                        $maintbl_stage  = 'stage_no';

                        if ($stat == 0 || $stat == 2) {
                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
                        } else {
                            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                        }

                        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

                        // Approver handling
                        $approverarray = [];
                        $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id, $group_id_name, $groupid);
                        if (strpos($approver, ',') !== false) {
                            $approverarray = array_map('trim', explode(',', $approver));
                        } else {
                            $approverarray = [$approver];
                        }
                        // When isPending is true or ispending == 'pending', session_id must be in approverarray
                        // Only the session user who is an approver can see the row
                        if (!in_array($session_id, $approverarray) && $tab == 'pending') {
                            return null;
                        } else {
                            return [
                                'req_no'           => htmlspecialchars($req_no),
                                'subtype_name'     => htmlspecialchars($subtype_name),
                                'company_name'     => htmlspecialchars($company_name),
                                'contact_person'   => htmlspecialchars($contact_person),
                                'contact_number'   => htmlspecialchars($contact_number),
                                'gst_treatment'    => htmlspecialchars($gst_treatment),
                                'gstin_number'     => htmlspecialchars($gstin_number),
                                'pan_tan'          => htmlspecialchars(!empty($pan_tan_list) ? $pan_tan . $pan_tan_list : 'Not Available'),
                                'created_by'       => htmlspecialchars($created_by_name),
                                'created_on'       => $created_on,
                                'status'           => $status,
                                'data'             => $data,
                                'remark'           => $stageremark
                            ];
                        }
                    }
                    function getRowDataAllMy($con, $fetch, $type)
                    {
                        $req_no           = $fetch->req_no;
                        $subtype_name     = $fetch->subtype_name;
                        $company_name     = $fetch->company_name;
                        $contact_person   = !empty($fetch->contact_person) ? $fetch->contact_person : 'Not Available';
                        $contact_number   = !empty($fetch->contact_number) ? $fetch->contact_number : 'Not Available';
                        $gst_treatment    = !empty($fetch->gst_treatment) ? $fetch->gst_treatment : 'Not Available';
                        $gstin_number     = !empty($fetch->gstin_number) ? $fetch->gstin_number : 'Not Available';
                        $created_by_name  = getAllemployeedetails($con, $fetch->created_by, 1);
                        $created_on       = date("d-m-Y H:i:s", strtotime($fetch->created_on));
                        if (!empty($fetch->pan)) {
                            $pan_tan       = "PAN : ";
                            $pan_tan_list  = $fetch->pan;
                        } else {
                            $pan_tan       = "TAN : ";
                            $pan_tan_list  = $fetch->tan;
                        }
                        $company_name     = $company_name . ($fetch->gstin_number || $pan_tan_list ? "(" : "") . ($fetch->gstin_number ? "GSTIN / UIN : " . $fetch->gstin_number . "," : "") . ($pan_tan_list ? $pan_tan . $pan_tan_list : "") . ($fetch->gstin_number || $pan_tan_list ? ")" : "");
                        // Approval and status data
                        $table       = 'fin_creditor_blacklisting_history';
                        $fieldname   = 'parent_id';
                        $refid       = $fetch->id;
                        $getfield    = "sts_remark";
                        $statuscol   = 'status';
                        $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);
                        $url         = "master_fin/Manage_Creditor_Blacklisting/pending_creditor_blacklisting.php?type=" . $type;
                        $menuid      = getMenuById($con, $url);
                        $stage_no    = $fetch->stage_no;
                        $stat        = $fetch->apv_status;
                        $org_id      = $fetch->org_id;
                        $prj_id      = $fetch->prj_id;
                        $subprj_id   = $fetch->subprj_id;
                        $empid       = $fetch->created_by;
                        $deptid      = getdeptid($con, $empid);
                        $request_amt = '';
                        $getfield_id = 'approve_by';
                        $tblid       = 'id';
                        $stage_nm    = "stage";
                        $group_id_name  = 'group_id';
                        $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                        $groupid        = getDbResult($con, 'group_id', $table, $where);
                        $maintable      = 'fin_creditor_blacklisting';
                        $maintbl_status = 'apv_status';
                        $maintbl_stage  = 'stage_no';

                        // Status text
                        if ($stat == 0 || $stat == 2) {
                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
                        } else {
                            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                        }

                        // Stage remark
                        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amt);
                        return [
                            'req_no'           => htmlspecialchars($req_no),
                            'subtype_name'     => htmlspecialchars($subtype_name),
                            'company_name'     => htmlspecialchars($company_name),
                            'contact_person'   => htmlspecialchars($contact_person),
                            'contact_number'   => htmlspecialchars($contact_number),
                            'gst_treatment'    => htmlspecialchars($gst_treatment),
                            'gstin_number'     => htmlspecialchars($gstin_number),
                            'pan_tan'          => htmlspecialchars(!empty($pan_tan_list) ? $pan_tan . $pan_tan_list : 'Not Available'),
                            'created_by'       => htmlspecialchars($created_by_name),
                            'created_on'       => $created_on,
                            'status'           => $status,
                            'data'             => $data,
                            'remark'           => $stageremark
                        ];
                    }
                    $rows = [];
                    $tab = $_POST['tab'];
                    if ($total_data > 0) {
                        while ($fetch = mysqli_fetch_object($statement)) {
                            if ($pageName == "Pending_Creditor_Blacklisting") {
                                $row = getRowDataPending($con, $fetch, $session_id, $tab, $type);
                                if ($row) $rows[] = $row;
                            } else {
                                $row = getRowDataAllMy($con, $fetch, $type);
                                if ($row) $rows[] = $row;
                            }
                        }
                    }
                    if (count($rows) > 0) {
                        $j = $start + 1;
                        foreach ($rows as $fetch_data) {
                            echo "<tr class='text-center'>
                        <td>{$j}</td>
                        <td>{$fetch_data['req_no']}</td>
                        <td>{$fetch_data['subtype_name']}</td>
                        <td>{$fetch_data['company_name']}</td>
                        <td>{$fetch_data['contact_person']}</td>
                        <td>{$fetch_data['contact_number']}</td>
                        <td>{$fetch_data['gst_treatment']}</td>
                        <td>{$fetch_data['gstin_number']}</td>
                        <td>{$fetch_data['pan_tan']}</td>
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
$mpdf->Output('creditor_' . strtolower($type_text) . '_' . date("dmYHis") . '.pdf', 'D');
exit();
?>