<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');

if (!function_exists('get_magic_quotes_runtime')) {
    function get_magic_quotes_runtime() {
        return false;
    }
}

require_once($_SERVER['DOCUMENT_ROOT'].'/erp/basic/crmretail/fpdf17/fpdf.php');

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->SetTextColor(139, 0, 0);
        $this->Cell(0, 8, 'TDS Listing', 0, 1, 'C');
        $this->Ln(2);
    }

    function Footer()
    {
        $this->SetY(-12);
        $this->SetFont('Arial', '', 8);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 8, 'Page '.$this->PageNo(), 0, 0, 'R');
    }

    function Row($data, $widths, $height)
    {
        $nb = 0;
        for ($i = 0; $i < count($data); $i++) {
            $nb = max($nb, $this->NbLines($widths[$i], $data[$i]));
        }
        $h = $height * $nb;
        $this->CheckPageBreak($h);
        for ($i = 0; $i < count($data); $i++) {
            $w = $widths[$i];
            $x = $this->GetX();
            $y = $this->GetY();
            $this->Rect($x, $y, $w, $h);
            $this->MultiCell($w, $height, $data[$i], 0, 'C');
            $this->SetXY($x + $w, $y);
        }
        $this->Ln($h);
    }

    function CheckPageBreak($h)
    {
        if ($this->GetY() + $h > $this->PageBreakTrigger) {
            $this->AddPage($this->CurOrientation);
        }
    }

    function NbLines($w, $txt)
    {
        $cw = &$this->CurrentFont['cw'];
        if ($w == 0) {
            $w = $this->w - $this->rMargin - $this->x;
        }
        $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', (string)$txt);
        $nb = strlen($s);
        if ($nb > 0 && $s[$nb - 1] == "\n") {
            $nb--;
        }
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $nl = 1;
        while ($i < $nb) {
            $c = $s[$i];
            if ($c == "\n") {
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
                continue;
            }
            if ($c == ' ') {
                $sep = $i;
            }
            $l += isset($cw[$c]) ? $cw[$c] : 0;
            if ($l > $wmax) {
                if ($sep == -1) {
                    if ($i == $j) {
                        $i++;
                    }
                } else {
                    $i = $sep + 1;
                }
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
            } else {
                $i++;
            }
        }
        return $nl;
    }
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$page_type = $_POST['page_type'] ?? '';
$sesid = $_POST['sesid'] ?? $sessionid;
$query = $_POST['query'] ?? '';

if (trim($query) == '') {
    $query = "SELECT x.*, a.`fullname` FROM master_tds x LEFT JOIN mstr_emp a ON x.`created_by` = a.`id` ORDER BY x.`id` DESC";
}

$url = "master_fin/manage_tds/mng_pending_tds.php";
$menuid = getMenuById($con, $url);
$result = mysqli_query($con, $query);

$pdf = new PDF();
$pdf->FPDF('L', 'mm', 'A4');
$pdf->SetMargins(5, 10, 5);
$pdf->SetAutoPageBreak(true, 12);
$pdf->AddPage();

$headers = array("Sl.No.", "Sub Type Name", "Remarks", "Created By", "Created On", "Status", "Approval Status", "Status Details", "Stage Remark");
$widths = array(12, 35, 45, 32, 24, 20, 28, 50, 41);

$pdf->SetFont('Arial', 'B', 8);
$pdf->SetFillColor(176, 204, 201);
$pdf->SetTextColor(0, 0, 0);
for ($i = 0; $i < count($headers); $i++) {
    $pdf->Cell($widths[$i], 8, $headers[$i], 1, 0, 'C', true);
}
$pdf->Ln();

$pdf->SetFont('Arial', '', 7);
$pdf->SetTextColor(0, 0, 0);

$i = 1;
if ($result) {
    while ($fetch = mysqli_fetch_object($result)) {
        $stat = $fetch->aprvl_status;
        $stage_no = $fetch->stage;
        $refid = $fetch->id;
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $project_id = "";
        $subproj_id = "";
        $orgn_id = "";
        $request_amount = "";
        $table = "master_tds_history";
        $fieldname = "master_tds_id";
        $refcolmn = "aprvl_status";
        $stage_nm = "aprvl_stage";
        $getfield_id = "aprvr_id";
        $group_id_nm = "group_id";
        $stagenocol = "aprvl_stage";
        $statuscol = "aprvl_status";
        $main_table_nm = 'master_tds';
        $main_table_stat_nm = 'aprvl_status';
        $main_table_stg_nm = 'stage';
        $tblid = 'id';
        $getfield = "remark";
        $where = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
        $approval_status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

        if ($stat == 0 || $stat == 2) {
            $status_details = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
        } else {
            $status_details = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
        }

        $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol, $request_amount);
        $datefomat = getdateformat($con);
        $created_on = (!empty($fetch->created_at) && $fetch->created_at != '0000-00-00 00:00:00') ? date($datefomat, strtotime($fetch->created_at)) : '-';
        $active_status = ($fetch->status == '1') ? 'Active' : 'In Active';

        if ($page_type != 'pending' || in_array($sesid, explode(',', $employeeid))) {
            $pdf->Row(array(
                $i,
                $fetch->subtypenm,
                $fetch->remarks,
                $fetch->fullname,
                $created_on,
                $active_status,
                $approval_status,
                $status_details,
                $parallel_stageremark
            ), $widths, 5);
            $i++;
        }
    }
}

if ($i == 1) {
    $pdf->Cell(array_sum($widths), 8, 'No Records Found', 1, 1, 'C');
}

$pdf->Output('manage_TDS.pdf', 'I');
exit;
?>