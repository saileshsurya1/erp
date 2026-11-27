<?php
ob_start();
require_once('../../../config.php');
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

// Validate type
if (!isset($_GET['type'])) {
    http_response_code(400);
    echo "Missing type parameter";
    exit;
}

$type = (int) $_GET['type'];

if ($type === 1) {
    // All Adjustment Entry invoices with Date Range
    $fdate = isset($_GET['fdate']) ? $_GET['fdate'] : '';
    $tdate = isset($_GET['tdate']) ? $_GET['tdate'] : '';

    // Validate date format (YYYY-MM-DD)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fdate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tdate)) {
        http_response_code(400);
        echo "Invalid date format, expected YYYY-MM-DD";
        exit;
    }

    $safeName = 'Adjustment Invoices _[ ' . $fdate . '_to_' . $tdate . ' ]';

    $extraConditoino = " AND DATE(a.updated) BETWEEN STR_TO_DATE('" . mysqli_real_escape_string($con, $fdate) . "', '%Y-%m-%d') AND STR_TO_DATE('" . mysqli_real_escape_string($con, $tdate) . "', '%Y-%m-%d')";
} else {
    http_response_code(400);
    echo "Invalid type parameter";
    exit;
}

// Generate unique filename
$baseFilename = $safeName;
$outFilename = $baseFilename . '.csv';


$tmpDir = sys_get_temp_dir();
$tmpPath = $tmpDir . DIRECTORY_SEPARATOR . $outFilename;
$file = fopen($tmpPath, 'w');
if ($file === false) {
    http_response_code(500);
    echo "Unable to create temporary file for export.";
    exit;
}
fwrite($file, "\xEF\xBB\xBF");



$headers = ['Voucher Date', 'Voucher Type Name', 'Reference Number', 'Reference Date', 'Voucher Number', 'Ledger Name', 'Ledger Amount', 'Ledger Amount Dr/Cr', 'Cost Centre/Classes', 'Voucher Narration'];
fputcsv($file, $headers);
// Main invoices

$mainSql = "SELECT a.id AS AdjId, a.adj_no, a.entry_date, a.manualdate,a.descp, a.org_id, a.refno, a.enterby,a.empcode, a.status,a.stageNo,a.uniqid,a.InvAmount,b.organisation, a.updated, sp.spname FROM adjustment_entry a INNER JOIN adjustment_entry_details p on (a.id = p.adj_id) LEFT JOIN prj_organisation b ON (a.org_id = b.id)  LEFT JOIN prj_subproject sp ON (sp.id = a.sprjId)  WHERE a.status='1' $extraConditoino GROUP BY a.id ORDER BY a.updated DESC  ";

$mainInvQuery = mysqli_query($con, $mainSql);
if (!$mainInvQuery) {
    fputcsv($file, ["ERROR", "SQL error: " . mysqli_error($con)]);
    fclose($file);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $outFilename . '"');
    readfile($tmpPath);
    unlink($tmpPath);
    exit;
}
if (mysqli_num_rows($mainInvQuery) > 0) {
    $slNo = 1;
    while ($rowQuery1 = mysqli_fetch_object($mainInvQuery)) {
        $Invoice_Date   = $rowQuery1->entry_date ?? '';   //  this is the while creator choosed date [treated as Invoice date]

        $InvoiceId      = $rowQuery1->AdjId;
        $CreatedDt      = $rowQuery1->manualdate ?? '';     //  this is the while invoice got submited Auto [treated as Created date]
        $ref_no         = $rowQuery1->adj_no ?? '';
        $total_amount   = $rowQuery1->InvAmount ?? '';
        $spname         = $rowQuery1->spname ?? 'Not Available';
        $createNarration = $rowQuery1->descp ?? '';



        $detailsQuery = mysqli_query($con, "SELECT * FROM adjustment_entry_details WHERE adj_id = '$InvoiceId'   ORDER BY id ASC");

        if ($detailsQuery) {
            $gstGroups = [];

            $first = true;
            while ($fetchp = mysqli_fetch_object($detailsQuery)) {

                $idd = $fetchp->id;
                $dc_typ = $fetchp->dc_typ;   // Debit or Credit 
                $inv_typ = $fetchp->inv_typ;   //  particular or Category
                $nm = $fetchp->nm;  // head type or name
                $dbt = $fetchp->dbt;  //  debit amount
                $crdt = $fetchp->crdt;  //  credit amount

                if ($dc_typ == '1') {
                    $trType = "DR";
                    $Amount = $dbt;
                } else {
                    $trType = "CR";
                    $Amount = $crdt;
                }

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
                    $name =  $col_nms . " (Client),  " . $trans_for . " (Type)," . $project_name . " (Project), " . $sub_prjname . " (Subproject), " . $unit_name . " (Unit)";
                } else if ($inv_typ == 12 && $trans_for1 == 1) {
                    $trans_for = 'EPC';
                    $name =   $col_nms . " (Client), " . $trans_for . " (Type)";
                } else $name =  $col_nms;

                // $name = $subtypenm . '---> ' .  $name;
                if ($first) {
                    fputcsv($file, [$CreatedDt, 'JOURNAL', $ref_no,  $CreatedDt, $ref_no,  $name, $Amount, $trType, $spname, $createNarration]);
                    $first = false;
                } else {
                    fputcsv($file, ['', '', '',  '', '',  $name, $Amount, $trType, '', '']);
                }
            }
        } else {
            fputcsv($file, ['There is some issue in fetching the expenditure details or expendintion details not available.']);
        }

    }
} else {
    fputcsv($file, ["No records found for the selected criteria."]);
}

fclose($file);
if (ob_get_length()) {
    @ob_end_clean();
}
header('Content-Description: File Transfer');
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $outFilename . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($tmpPath));
readfile($tmpPath);
@unlink($tmpPath);
exit;
