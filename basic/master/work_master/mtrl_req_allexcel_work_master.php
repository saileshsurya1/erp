<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');

$sessionid = (int)($_SESSION['ERP_SESS_ID'] ?? 0);
if ($sessionid <= 0) { http_response_code(401); exit('Session expired. Please log in again.'); }
$menuid = (int)($_REQUEST['menuid'] ?? 0);
if ($menuid <= 0) { $menuid = (int)getMenuById($con, 'master/work_master/virtual_mtrl_list.php'); }
$material = trim((string)($_REQUEST['material'] ?? $_REQUEST['mtrl'] ?? ''));
$project = trim((string)($_REQUEST['project'] ?? ''));
$createby = trim((string)($_REQUEST['createby'] ?? ''));
$uom = trim((string)($_REQUEST['uom'] ?? ''));
$status = trim((string)($_REQUEST['sts'] ?? ''));
$search = trim((string)($_REQUEST['searchall'] ?? ''));
$tab = trim((string)($_REQUEST['tab_listdata'] ?? ''));
$fromDate = trim((string)($_REQUEST['from_dt'] ?? ''));
$toDate = trim((string)($_REQUEST['to_dt'] ?? ''));

$where = [];
$params = [];
$types = '';
// Match the dashboard default: current employee unless Created By is selected.
if ($createby !== '' && ctype_digit($createby) && (int)$createby > 0) { $where[] = 'wm.created_by = ?'; $params[] = (int)$createby; $types .= 'i'; }
else { $where[] = 'wm.created_by = ?'; $params[] = $sessionid; $types .= 'i'; }
if ($project !== '') { $where[] = 'p.pname = ?'; $params[] = $project; $types .= 's'; }
if ($material !== '') { $where[] = "COALESCE(NULLIF(vm.material_name,''), NULLIF(wmi.alias,'')) LIKE ?"; $params[] = '%'.$material.'%'; $types .= 's'; }
if ($uom !== '') { $where[] = 'wmi.uom LIKE ?'; $params[] = '%'.$uom.'%'; $types .= 's'; }
// Tabs take precedence, as they do in the dashboard's tab navigation.
$tabStatusApplied = false;
switch ($tab) {
 case 'pending_tab': $where[] = 'wm.status IN (0,2)'; $tabStatusApplied = true; break;
 case 'approval_tab': $where[] = 'wm.status = 1'; $tabStatusApplied = true; break;
 case 'recheck_tab': $where[] = 'wm.status = 3'; $tabStatusApplied = true; break;
 case 'reject_tab': $where[] = 'wm.status = 6'; $tabStatusApplied = true; break;
 case 'hold_tab': $where[] = 'wm.status = 4'; $tabStatusApplied = true; break;
}
if (!$tabStatusApplied && $status !== '' && $status !== 'all' && ctype_digit($status)) {
 if ((int)$status === 0) { $where[] = 'wm.status IN (0,2)'; }
 else { $where[] = 'wm.status = ?'; $params[] = (int)$status; $types .= 'i'; }
}
if ($search !== '') {
 $where[] = "(wm.unique_id LIKE ? OR vm.material_name LIKE ? OR wmi.alias LIKE ? OR wmi.hsn_code LIKE ? OR wmi.uom LIKE ? OR wm.remark LIKE ? OR CAST(wm.created_by AS CHAR) LIKE ? OR emp.fullname LIKE ? OR org.organisation LIKE ? OR p.pname LIKE ?)";
 for ($i=0; $i<10; $i++) { $params[] = '%'.$search.'%'; $types .= 's'; }
}
foreach ([['value'=>$fromDate,'op'=>'>=','suffix'=>'00:00:00'], ['value'=>$toDate,'op'=>'<=','suffix'=>'23:59:59']] as $dateFilter) {
 $raw = $dateFilter['value'];
 if ($raw !== '') {
  $normalized = str_replace('/', '-', $raw);
  $dt = DateTime::createFromFormat('!Y-m-d', $normalized);
  if ($dt && $dt->format('Y-m-d') === $normalized) { $where[] = 'wm.created_on '.$dateFilter['op'].' ?'; $params[] = $dt->format('Y-m-d').' '.$dateFilter['suffix']; $types .= 's'; }
 }
}
$sql = "SELECT wm.id, wm.unique_id, wm.project_id, wm.org_id, wm.created_by, wm.created_on, wm.status, wm.stage, wm.remark,
 COALESCE(p.pname, CAST(wm.project_id AS CHAR), '-') AS project_name,
 COALESCE(org.organisation, '-') AS organisation,
 COALESCE(emp.fullname, '-') AS created_by_name,
 GROUP_CONCAT(DISTINCT COALESCE(NULLIF(vm.material_name,''), NULLIF(wmi.alias,'')) ORDER BY wmi.id SEPARATOR ', ') AS materials,
 GROUP_CONCAT(DISTINCT wmi.uom ORDER BY wmi.id SEPARATOR ', ') AS uoms
 FROM prj_work_master wm
 LEFT JOIN prj_work_material wmi ON wmi.work_master_id=wm.id
 LEFT JOIN prj_material vm ON vm.id=wmi.material_id
 LEFT JOIN mstr_emp emp ON emp.id=wm.created_by
 LEFT JOIN prj_organisation org ON org.id=wm.org_id
 LEFT JOIN prj_project p ON p.id=wm.project_id
 WHERE ".implode(' AND ', $where)."
 GROUP BY wm.id ORDER BY wm.created_on DESC, wm.id DESC";
$stmt = $con->prepare($sql);
if ($types !== '') { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$res = $stmt->get_result();
$statusLabels = [0=>'Request Raised',1=>'Approved',2=>'Request Raised',3=>'Recheck',4=>'Hold',6=>'Rejected'];
function xesc($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
function virtualApprovalDetails($con, $row, $menuid) {
 $workMasterId = (int)$row['id'];
 $approveStatus = (string)$row['status'];
 $createdBy = (int)$row['created_by'];
 $projectId = (int)$row['project_id'];
 $orgId = (int)($row['org_id'] ?? 0);
 $stage = (int)$row['stage'];
 $requestAmount = '';
 $pendingWith = '-';
 if (in_array($approveStatus, ['0','2'], true)) {
  $deptId = getdeptid($con, $createdBy);
  $historyTable = 'project_work_master_history';
  $historyForeignKey = 'work_master_id';
  $historyApproverColumn = 'action_by';
  $historyStatusColumn = 'status';
  $historyStageColumn = 'stage';
  $groupIdColumn = 'work_master_id';
  $mainIdColumn = 'id';
  $groupId = getDbResult($con, 'work_master_id', $historyTable, "$historyForeignKey = '$workMasterId' ORDER BY id DESC LIMIT 1");
  $pendingWith = payliststatuswith($con, $menuid, $stage, $approveStatus, $projectId, 0, $deptId, $requestAmount, $createdBy, $historyTable, $historyForeignKey, $historyApproverColumn, $historyStatusColumn, $mainIdColumn, $workMasterId, $historyStageColumn, $orgId, $groupIdColumn, $groupId, 'prj_work_master', 'status', 'stage');
 } else {
  $pendingWith = statuswithother($con, 'project_work_master_history', 'work_master_id', $workMasterId, $approveStatus, 'action_by', 'status');
 }
 $stageRemark = getapprovalremark($con, $menuid, 'project_work_master_history', $workMasterId, $stage, 'work_master_id', 'stage', 'status', $requestAmount);
 return [$pendingWith ?: '-', ($stageRemark !== '' && $stageRemark !== null) ? $stageRemark : '-'];
}
?>
<?php
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="virtual_material_all.xls"');
?>
<!doctype html><html><head><meta charset="utf-8"></head><body>
<table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-family:Arial;">
<tr><th colspan="11">Virtual Material List - All Records</th></tr>
<tr><th>Sl. No.</th><th>Unique ID</th><th>Project</th><th>Organisation</th><th>Materials</th><th>UOM</th><th>Created By</th><th>Created On</th><th>Status</th><th>Pending With</th><th>Stage Remark</th></tr>
<?php $i=1; while ($r=$res->fetch_assoc()): [$pendingWith, $stageRemark] = virtualApprovalDetails($con, $r, $menuid); ?>
<tr><td><?= $i++ ?></td><td><?= xesc($r['unique_id']) ?></td><td><?= xesc($r['project_name']) ?></td><td><?= xesc($r['organisation']) ?></td><td><?= xesc($r['materials'] ?: '-') ?></td><td><?= xesc($r['uoms'] ?: '-') ?></td><td><?= xesc($r['created_by_name']) ?></td><td><?= xesc($r['created_on']) ?></td><td><?= xesc($statusLabels[(int)$r['status']] ?? 'Unknown') ?></td><td><?= xesc($pendingWith) ?></td><td><?= xesc($stageRemark) ?></td></tr>
<?php endwhile; $stmt->close(); ?>
</table></body></html>
