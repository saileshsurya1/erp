<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');

if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$query = isset($_GET['query']) ?  urldecode($_GET['query']) : '';
$pageName = isset($_GET['pageNam']) ? mysqli_real_escape_string($con, $_GET['pageNam']) : '';

if (empty($query) || empty($pageName)) {
    die("Invalid input.");
}

$statement = mysqli_query($con, $query);
if (!$statement) {
    die("Error in query: " . mysqli_error($con));
}

$total_data = mysqli_num_rows($statement);

$mpdf = new mPDF('c', 'A4-L', 9, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">Adjustment Invoices</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("https://erpsurya.co.in/basic/settings/images/logo2.png");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 10;
ob_start();

$url = "finance/AdjustmentAll/adjustmentEntList.php";
$menuid = getMenuById($con, $url);

?>

<style>
    /* Updated CSS without variables */
    .rchkstyles {
        background-color: #ffbe93;
        color: #a74402;
        width: 100%;
        vertical-align: middle;
    }

    .penstyles {
        background-color: #fbb10f3d;
        color: #cf8e09;
        width: 100%;
        vertical-align: middle;
    }

    .initialstyle {
        background-color: #e7e7ff;
        color: #696cff;
        width: 100%;
    }

    .canstyle {
        background-color: #f5c0cd;
        color: #ed063ed6;
        width: 100%;
        vertical-align: middle;
    }

    .appstyle {
        background-color: #4ee1043d;
        color: #419f0f;
        width: 100%;
        vertical-align: middle;
    }

    .hldstyles {
        background-color: #a09a1a9c;
        color: #5b6118;
        width: 100%;
        vertical-align: middle;
    }

    .notststyles {
        background-color: #0f91fb3d;
        color: #053967;
        width: 100%;
        vertical-align: middle;
    }

    /* stsdetails style */
    .rchksdatasts {
        font-weight: bold;
        color: #a74402;
        vertical-align: middle;
    }

    .pensdatasts {
        color: #cf8e09;
        font-weight: bold;
        vertical-align: middle;
    }

    .initialdatasts {
        font-weight: bold;
        color: #696cff;
        vertical-align: middle;
    }

    .candatasts {
        font-weight: bold;
        color: #ed063ed6;
        vertical-align: middle;
    }

    .appdatasts {
        font-weight: bold;
        color: #419f0f;
        vertical-align: middle;
    }

    .hldsdatasts {
        font-weight: bold;
        color: #82530d;
        vertical-align: middle;
    }

    .notsdatasts {
        font-weight: bold;
        color: #053967;
        vertical-align: middle;
    }

    table {
        width: 100%;
    }

    th,
    td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
    }

    th {
        background-color: #f9f9f9;
        /* Light background for header */
    }

    h2 {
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
                        <th class="text-center fw-bold">S/N</th>
                        <th class="text-center fw-bold">Invoice No.</th>
                        <th class="text-center fw-bold">Organisation Name</th>
                        <th class="text-center fw-bold">Project Name</th>
                        <th class="text-center fw-bold">Sub Project Name</th>
                        <th class="text-center fw-bold">Debit Party</th>
                        <th class="text-center fw-bold">Credit Party</th>
                        <th class="text-center fw-bold">Invoice Value</th>
                        <th class="text-center fw-bold">Invoice Dt</th>
                        <th class="text-center fw-bold">Created By</th>
                        <th class="text-center fw-bold">Created On</th>
                        <th class="text-center fw-bold">Status</th>
                        <th class="text-center fw-bold">Status Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($total_data > 0) {
                        $i = 1;
                        if ($pageName == 'Alldata') {
                            while ($fetchp = mysqli_fetch_object($statement)) {
                                // Fetch data
                                $invno = $fetchp->adj_no;
                                $organisation = $fetchp->organisation;
                                $InvAmount = number_format($fetchp->InvAmount, 2);
                                $entry_date = date('d-m-Y', strtotime($fetchp->manualdate));
                                $InvDate = date('d-m-Y', strtotime($fetchp->entry_date));

                                $createdBy = $fetchp->enterby;
                                $parentTableId = $fetchp->AdjId;
                                $status = $fetchp->status;
                                $stageNo = $fetchp->stageNo;
                                $SpStatusFun = getStsandStsdtlsStyle($status);
                                $detststyle = $SpStatusFun['detststyle'];
                                
                                $pname = $fetchp->pname;
                                $spname = $fetchp->spname;
                                if(empty($pname)) $pname = 'Not Available';
                                if(empty($spname)) $spname = 'Not Available';

                                $empcode = $fetchp->empcode;
                                $deptid = getdeptid($con, $empcode);
                                $drList = [];
                                $crList = [];
                                $result = mysqli_query($con, "SELECT * FROM adjustment_entry_details WHERE adj_id='$parentTableId'");
                                while ($fetchp = mysqli_fetch_object($result)) {
                                    $dc_typ = $fetchp->dc_typ;  // Debit or Credit 
                                    $inv_typ = $fetchp->inv_typ;  // Particular or Category
                                    $nm = $fetchp->nm;  // Head type or name
                                    $dbt = $fetchp->dbt;  // Debit amount
                                    $crdt = $fetchp->crdt;  // Credit amount


                                    $getbmsqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype`  WHERE id='$inv_typ' AND `status`='1'");
                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                        $id = $fthbms->id;
                                        $subtypenm = $fthbms->subtypenm;
                                        $lnkwith = $fthbms->lnkwith;
                                        $col_nm = $fthbms->col_nm;
                                    }
                                    if ($col_nm != '') {
                                        $qury = mysqli_query($con, "SELECT id,$col_nm FROM $lnkwith WHERE id='$nm'");
                                        while ($row = mysqli_fetch_object($qury)) {
                                            $col_nms = $row->$col_nm;
                                        }
                                    } else $col_nms = "NA";

                                    $trans_for1 = $fetchp->trans_for;
                                    if ($inv_typ == 12 && $trans_for1 == 2) {
                                        $trans_for = 'RESCO';
                                        $prj = $fetchp->prj;
                                        $subprj = $fetchp->subprj;
                                        $unit = $fetchp->unit;
                                        /* get project name*/
                                        $get_prj = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE id='$prj' ");
                                        $fthprj = mysqli_fetch_object($get_prj);
                                        $project_name = $fthprj->pname;
                                        /* get sub project name*/
                                        $get_subprj = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE id='$subprj' ");
                                        $fth_subprj = mysqli_fetch_object($get_subprj);
                                        $sub_prjname = $fth_subprj->spname;
                                        /* get unit name*/
                                        $get_untdtls = mysqli_query($con, "SELECT `id`, `unitname` FROM `resco_unitbill` WHERE `id`='$unit'");
                                        $ftch_untdtls = mysqli_fetch_object($get_untdtls);
                                        $unit_name = $ftch_untdtls->unitname;
                                        $name = "<b>" . $col_nms . " (Client),  </b>" . $trans_for . " (Type)," . $project_name . " (Project), " . $sub_prjname . " (Subproject), " . $unit_name . " (Unit)";
                                    } else if ($inv_typ == 12 && $trans_for1 == 1) {
                                        $trans_for = 'EPC';
                                        $name = "<b>" .  $col_nms . " (Client), </b>" . $trans_for . " (Type)";
                                    } else $name = "<b>" . $col_nms . "</b>";



                                    // Categorize into Credit or Debit columns
                                    if ($dc_typ == '1') {
                                        $drList[] = "{$subtypenm} -> " . " {$name}  ( " . $dbt . " )";
                                    } elseif ($dc_typ == '2') {
                                        $crList[] = "{$subtypenm} -> " . "{$name} ( " . $crdt . " )";
                                    }
                                }


                                // Fetch status details
                                if (in_array($status, [0, 2])) {
                                    $stsdetails = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, $fetchp->InvAmount, $fetchp->empcode, 'adjustment_actn_history', 'adj_id', 'createdBy', 'status', 'id', $parentTableId, 'stageNo');
                                } else {
                                    $stsdetails = statuswithother($con, 'adjustment_actn_history', 'adj_id', $parentTableId, $status, 'createdBy', 'status');
                                }
                                $statusNm = getstatus($con, 'adjustment_actn_history', 'adj_id', $parentTableId, 'remark', 'status');

                                // Output row
                                echo "
                                <tr>
                                    <td class='text-center'>{$i}</td>
                                    <td class='text-center'>{$invno}</td>
                                    <td>{$organisation}</td>
                                    <td>{$pname}</td>
                                    <td>{$spname}</td>
                                    <td class='text-left'>";
                                if (!empty($drList)) {
                                    echo "<ul class='list-group mb-0'>";
                                    foreach ($drList as $drNames) {
                                        echo "<li class='list-group-item p-1'>{$drNames}</li>";
                                    }
                                    echo "</ul>";
                                }
                                echo "</td>
                                    <td class='text-left'>";
                                if (!empty($crList)) {
                                    echo "<ul class='list-group mb-0'>";
                                    foreach ($crList as $crName) {
                                        echo "<li class='list-group-item p-1'>{$crName}</li>";
                                    }
                                    echo "</ul>";
                                }
                                echo "</td>
                                    <td class='text-right'>{$InvAmount}</td>
                                    <td class='text-center'>{$InvDate}</td>
                                    <td class='text-center'>{$createdBy}</td>
                                    <td class='text-center'>{$entry_date}</td>
                                    <td class='text-center {$detststyle}'>{$statusNm}</td>
                                    <td class='text-center {$detststyle}'>{$stsdetails}</td>
                                </tr>";

                                $i++;
                            }
                        } else if ($pageName == 'Approverpending') {
                            while ($fetchp = mysqli_fetch_object($statement)) {
                                // Fetch data
                                $invno = $fetchp->adj_no;
                                $organisation = $fetchp->organisation;
                                $InvAmount = number_format($fetchp->InvAmount, 2);
                                // $entry_date = date('d-m-Y', strtotime($fetchp->entry_date));

                                $entry_date = date('d-m-Y', strtotime($fetchp->manualdate));
                                $InvDate = date('d-m-Y', strtotime($fetchp->entry_date));
                                $createdBy = $fetchp->enterby;
                                $parentTableId = $fetchp->AdjId;
                                $status = $fetchp->status;
                                $stageNo = $fetchp->stageNo;
                                $SpStatusFun = getStsandStsdtlsStyle($status);
                                $detststyle = $SpStatusFun['detststyle'];
                                $empcode = $fetchp->empcode;
                                $deptid = getdeptid($con, $empcode);

                                $approverarray = [];
                                $approver = getapprover($con, $menuid, $stageNo, $status, '', '', $deptid, $InvAmount, $empcode);
                                if (strpos($approver, ',') !== false) {
                                    $approverarray = array_map('trim', explode(',', $approver));
                                } else {
                                    $approverarray = array(trim($approver));
                                }
                                $drList = [];
                                $crList = [];
                                if (in_array($sessionid, $approverarray)) {

                                    $result = mysqli_query($con, "SELECT * FROM adjustment_entry_details WHERE adj_id='$parentTableId'");
                                    while ($fetchp = mysqli_fetch_object($result)) {
                                        $dc_typ = $fetchp->dc_typ;  // Debit or Credit 
                                        $inv_typ = $fetchp->inv_typ;  // Particular or Category
                                        $nm = $fetchp->nm;  // Head type or name
                                        $dbt = $fetchp->dbt;  // Debit amount
                                        $crdt = $fetchp->crdt;  // Credit amount


                                        $getbmsqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype`  WHERE id='$inv_typ' AND `status`='1'");
                                        while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                            $id = $fthbms->id;
                                            $subtypenm = $fthbms->subtypenm;
                                            $lnkwith = $fthbms->lnkwith;
                                            $col_nm = $fthbms->col_nm;
                                        }
                                        if ($col_nm != '') {
                                            $qury = mysqli_query($con, "SELECT id,$col_nm FROM $lnkwith WHERE id='$nm'");
                                            while ($row = mysqli_fetch_object($qury)) {
                                                $col_nms = $row->$col_nm;
                                            }
                                        } else $col_nms = "NA";

                                        $trans_for1 = $fetchp->trans_for;
                                        if ($inv_typ == 12 && $trans_for1 == 2) {
                                            $trans_for = 'RESCO';
                                            $prj = $fetchp->prj;
                                            $subprj = $fetchp->subprj;
                                            $unit = $fetchp->unit;
                                            /* get project name*/
                                            $get_prj = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE id='$prj' ");
                                            $fthprj = mysqli_fetch_object($get_prj);
                                            $project_name = $fthprj->pname;
                                            /* get sub project name*/
                                            $get_subprj = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE id='$subprj' ");
                                            $fth_subprj = mysqli_fetch_object($get_subprj);
                                            $sub_prjname = $fth_subprj->spname;
                                            /* get unit name*/
                                            $get_untdtls = mysqli_query($con, "SELECT `id`, `unitname` FROM `resco_unitbill` WHERE `id`='$unit'");
                                            $ftch_untdtls = mysqli_fetch_object($get_untdtls);
                                            $unit_name = $ftch_untdtls->unitname;
                                            $name = "<b>" . $col_nms . " (Client),  </b>" . $trans_for . " (Type)," . $project_name . " (Project), " . $sub_prjname . " (Subproject), " . $unit_name . " (Unit)";
                                        } else if ($inv_typ == 12 && $trans_for1 == 1) {
                                            $trans_for = 'EPC';
                                            $name = "<b>" .  $col_nms . " (Client), </b>" . $trans_for . " (Type)";
                                        } else $name = "<b>" . $col_nms . "</b>";



                                        // Categorize into Credit or Debit columns
                                        if ($dc_typ == '1') {
                                            $drList[] = "{$subtypenm} -> " . " {$name}  ( " . $dbt . " )";
                                        } elseif ($dc_typ == '2') {
                                            $crList[] = "{$subtypenm} -> " . "{$name} ( " . $crdt . " )";
                                        }
                                    }

                                    if (in_array($status, [0, 2])) {
                                        $stsdetails = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, $fetchp->InvAmount, $fetchp->empcode, 'adjustment_actn_history', 'adj_id', 'createdBy', 'status', 'id', $parentTableId, 'stageNo');
                                    } else {
                                        $stsdetails = statuswithother($con, 'adjustment_actn_history', 'adj_id', $parentTableId, $status, 'createdBy', 'status');
                                    }
                                    $statusNm = getstatus($con, 'adjustment_actn_history', 'adj_id', $parentTableId, 'remark', 'status');

                                    // Output row
                                    echo "
                                    <tr>
                                        <td class='text-center'>{$i}</td>
                                        <td class='text-center'>{$invno}</td>
                                        <td>{$organisation}</td>
                                        <td>{$pname}</td>
                                        <td>{$spname}</td>
                                        <td class='text-left'>";
                                    if (!empty($drList)) {
                                        echo "<ul class='list-group mb-0'>";
                                        foreach ($drList as $drNames) {
                                            echo "<li class='list-group-item p-1'>{$drNames}</li>";
                                        }
                                        echo "</ul>";
                                    }
                                    echo "</td>
                                        <td class='text-left'>";
                                    if (!empty($crList)) {
                                        echo "<ul class='list-group mb-0'>";
                                        foreach ($crList as $crName) {
                                            echo "<li class='list-group-item p-1'>{$crName}</li>";
                                        }
                                        echo "</ul>";
                                    }
                                    echo "</td>
                                        <td class='text-right'>{$InvAmount}</td>
                                        <td class='text-center'>{$InvDate}</td>
                                        <td class='text-center'>{$createdBy}</td>
                                        <td class='text-center'>{$entry_date}</td>
                                        <td class='text-center {$detststyle}'>{$statusNm}</td>
                                        <td class='text-center {$detststyle}'>{$stsdetails}</td>
                                    </tr>";
                                    $i++;
                                }
                            }
                        }
                    } else {
                        echo '<tr align="center"><td colspan="10">No data available</td></tr>';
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
$mpdf->Output($pageName . '.pdf', 'D');
exit();
?>