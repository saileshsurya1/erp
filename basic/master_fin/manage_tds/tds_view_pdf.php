<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/erp/basic/crmretail/fpdf17/fpdf.php');

$id = $_GET['id'] ?? '';
if (empty($id)) {
	die('Missing id');
}

$q = mysqli_query($con, "SELECT mt.*, fgs.subtypenm AS grouping_subtype_name, a.fullname as created_by_name FROM master_tds mt LEFT JOIN fin_grouping_subtype fgs ON mt.fin_grouping_subtype_id = fgs.id LEFT JOIN mstr_emp a ON mt.created_by = a.id WHERE mt.id = '".intval($id)."'");
$fetch = mysqli_fetch_object($q);

class PDF_Detail extends FPDF {
	function Header() {
		$this->SetFont('Arial','B',14);
		$this->Cell(0,8,'TDS Record Details',0,1,'C');
		$this->Ln(2);
	}
}

$pdf = new PDF_Detail('P','mm','A4');
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

$datefmt = getdateformat($con);
$created_on = (!empty($fetch->created_at) && $fetch->created_at != '0000-00-00 00:00:00') ? date($datefmt.' g:i A', strtotime($fetch->created_at)) : 'NA';
$status = ($fetch->status == '1') ? 'Active' : 'Inactive';
$subtypenm = !empty($fetch->grouping_subtype_name) ? $fetch->grouping_subtype_name : 'NA';
$created_by_name = !empty($fetch->created_by_name) ? $fetch->created_by_name : 'NA';
$attachment = !empty($fetch->attachment) ? $fetch->attachment : 'No Attachment';
$remarks = !empty($fetch->remarks) ? $fetch->remarks : 'NA';

$pdf->SetFont('Arial','B',11);
$pdf->Cell(40,8,'Sub Type Name:');
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,8,$subtypenm,0,1);

$pdf->SetFont('Arial','B',11);
$pdf->Cell(40,8,'Status:');
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,8,$status,0,1);

$pdf->SetFont('Arial','B',11);
$pdf->Cell(40,8,'Created By:');
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,8,$created_by_name,0,1);

$pdf->SetFont('Arial','B',11);
$pdf->Cell(40,8,'Created At:');
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,8,$created_on,0,1);

$pdf->SetFont('Arial','B',11);
$pdf->Cell(40,8,'Attachment:');
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,8,$attachment,0,1);

$pdf->Ln(4);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,6,'Remarks:',0,1);
$pdf->SetFont('Arial','',11);
$pdf->MultiCell(0,6,$remarks);

$pdf->Ln(6);

// Approval Trail (include last-updater if present)
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,'Approval Trail',0,1);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(12,7,'Sl.',1,0,'C');
$pdf->Cell(40,7,'Status',1,0,'C');
$pdf->Cell(45,7,'Action By',1,0,'C');
$pdf->Cell(60,7,'Message',1,0,'C');
$pdf->Cell(33,7,'Date Time',1,0,'C');
$pdf->Cell(30,7,'IP',1,1,'C');
$pdf->SetFont('Arial','',10);

// detect last updater
$last_updater_id = null;
$last_update_time = null;
foreach (['updated_by','modified_by','last_updated_by','updated_by_id'] as $fld) {
	if (!empty($fetch->$fld)) { $last_updater_id = $fetch->$fld; break; }
}
foreach (['updated_at','modified_at','last_updated_at'] as $fld) {
	if (!empty($fetch->$fld)) { $last_update_time = $fetch->$fld; break; }
}

$rowno = 1;
if ($last_updater_id) {
	$emp_q = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = " . intval($last_updater_id));
	$emp = mysqli_fetch_object($emp_q);
	$up_name = $emp->fullname ?? 'Unknown';
	$display_time = 'NA';
	if (!empty($last_update_time) && $last_update_time != '0000-00-00 00:00:00') {
		$display_time = date($datefmt.' H:i:s', strtotime($last_update_time));
	}
	$pdf->Cell(12,7,$rowno,1,0,'C');
	$pdf->Cell(40,7,'Record Updated',1,0,'C');
	$pdf->Cell(45,7,$up_name,1,0,'C');
	$pdf->Cell(60,7,'Updated record values',1,0,'C');
	$pdf->Cell(33,7,$display_time,1,0,'C');
	$pdf->Cell(30,7,'-',1,1,'C');
	$rowno++;
}

$hist_q = mysqli_query($con, "SELECT * FROM master_tds_history WHERE master_tds_id = " . intval($id) . " ORDER BY id ASC");
while ($row = mysqli_fetch_object($hist_q)) {
	$emp_q = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = " . intval($row->aprvr_id));
	$emp = mysqli_fetch_object($emp_q);
	$empname = $emp->fullname ?? 'Unknown';
	$created_on = (!empty($row->created_at) && $row->created_at != '0000-00-00 00:00:00') ? date($datefmt.' H:i:s', strtotime($row->created_at)) : 'NA';
	$msg = !empty($row->msg) ? $row->msg : 'Not Available';
	$remark = !empty($row->remark) ? $row->remark : 'Not Available';

	// ensure message fits; use MultiCell for the Message column if long
	$pdf->Cell(12,7,$rowno,1,0,'C');
	$pdf->Cell(40,7,$remark,1,0,'C');
	$pdf->Cell(45,7,$empname,1,0,'C');
	// For Message, use a cell of fixed height; if too long it will wrap poorly — keep it short
	$pdf->Cell(60,7,$msg,1,0,'C');
	$pdf->Cell(33,7,$created_on,1,0,'C');
	$pdf->Cell(30,7,($row->ip_address ? $row->ip_address : '-'),1,1,'C');
	$rowno++;
}

$pdf->Output('TDS_Record_'.$id.'.pdf','I');
exit;
?>