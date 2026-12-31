<?php
/**
 * Secure Transactional Approval Matrix Submit Handler (Add)
 */
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();
mma_require_post_csrf_json();

$rawPayload = isset($_POST['payload']) ? (string)$_POST['payload'] : '';
$data = json_decode($rawPayload, true);
if (!is_array($data)) {
    mma_json_response(array('ok' => false, 'error' => 'Invalid submission payload.'), 400);
}

$mainMenuId   = isset($data['module_id']) ? (int)$data['module_id'] : 0;
$parentMenuId = isset($data['parent_menu_id']) ? (int)$data['parent_menu_id'] : 0;
$menuId       = isset($data['menu_id']) ? (int)$data['menu_id'] : 0;
$auditReq     = (isset($data['audit_req']) && in_array((string)$data['audit_req'], array('0', '1'), true)) ? (string)$data['audit_req'] : '0';
$priorityReq  = (isset($data['priority_req']) && in_array((string)$data['priority_req'], array('0', '1', '2', '3'), true)) ? (string)$data['priority_req'] : '0';
$finalStage   = (isset($data['final_stage_req']) && in_array((string)$data['final_stage_req'], array('0', '1'), true)) ? (string)$data['final_stage_req'] : '0';
$finStatus    = (isset($data['financial_status']) && in_array((string)$data['financial_status'], array('0', '1'), true)) ? (string)$data['financial_status'] : '0';
$cashRangeReq = ($finStatus === '1' && isset($data['cash_range_req']) && (string)$data['cash_range_req'] === '1') ? '1' : '0';
$aprvlMessage = trim((string)($data['aprvl_message'] ?? ''));

if ($mainMenuId <= 0 || $menuId <= 0) {
    mma_json_response(array('ok' => false, 'error' => 'Please select Module and Form Menu.'), 422);
}
if ($parentMenuId <= 0) {
    $parentMenuId = $mainMenuId;
}

// Check duplicate matrix for same menu_id
$dup = mma_db_one($con, "SELECT id FROM module_approval_matrix WHERE menu_id = ? LIMIT 1", 'i', array($menuId));
if ($dup === false) {
    mma_json_response(array('ok' => false, 'error' => 'Unable to verify existing approval matrices.'), 500);
}
if ($dup !== null) {
    mma_json_response(array('ok' => false, 'error' => 'An approval matrix already exists for this menu.'), 409);
}

$allowedAbbr = array('BH', 'ZH', 'DH', 'VH', 'PM', 'PI', 'IN', 'RA', 'SM', 'FM', 'LM', 'OM');
$ranges = isset($data['ranges']) && is_array($data['ranges']) ? $data['ranges'] : array();
if (empty($ranges)) {
    mma_json_response(array('ok' => false, 'error' => 'Please add at least one approval stage.'), 422);
}

// Helper to validate a list of stages inside a range (or non-financial matrix)
function mma_validate_stages_block($stages, $allowedAbbr, $labelPrefix = '') {
    if (!is_array($stages) || empty($stages)) {
        return $labelPrefix . 'At least one stage is required.';
    }
    $stageNums = array();
    $nonInAbbr = array();
    foreach ($stages as $idx => $s) {
        $num = isset($s['stage_no']) ? (int)$s['stage_no'] : 0;
        $name = trim((string)($s['stage_name'] ?? ''));
        $isParallel = isset($s['is_parallel']) ? (int)$s['is_parallel'] : 0;
        $abbr = strtoupper(trim((string)($s['abbr'] ?? '')));

        if ($num < 1 || $num > 20) {
            return $labelPrefix . 'Stage #' . ($idx + 1) . ': Stage number must be between 1 and 20.';
        }
        if ($name === '' || mma_strlen($name) > 150) {
            return $labelPrefix . 'Stage #' . ($idx + 1) . ': Stage name is required (max 150 chars).';
        }
        if (!in_array($isParallel, array(0, 1, 2, 3, 4), true)) {
            return $labelPrefix . 'Stage #' . ($idx + 1) . ': Invalid approval mode.';
        }
        $stageNums[] = $num;

        if ($isParallel === 0 || $isParallel === 1) {
            if (!in_array($abbr, $allowedAbbr, true)) {
                return $labelPrefix . 'Stage "' . $name . '": Please select a valid Position.';
            }
            if ($abbr !== 'IN') {
                $nonInAbbr[] = $abbr;
            } else {
                $emps = isset($s['employees']) && is_array($s['employees']) ? array_filter(array_map('intval', $s['employees'])) : array();
                if (empty($emps)) {
                    return $labelPrefix . 'Stage "' . $name . '": Please select at least one Individual employee.';
                }
            }
        } elseif ($isParallel === 2 || $isParallel === 4) {
            $jpAbbr = isset($s['jp_abbr']) && is_array($s['jp_abbr']) ? array_intersect($s['jp_abbr'], $allowedAbbr) : array();
            $jpEmps = isset($s['employees']) && is_array($s['employees']) ? array_filter(array_map('intval', $s['employees'])) : array();
            if (empty($jpAbbr) && empty($jpEmps)) {
                return $labelPrefix . 'Stage "' . $name . '": Select at least one position or employee.';
            }
        } elseif ($isParallel === 3) {
            $groups = isset($s['sp_groups']) && is_array($s['sp_groups']) ? $s['sp_groups'] : array();
            if (empty($groups)) {
                return $labelPrefix . 'Stage "' . $name . '": Add at least one Sequence Parallel group.';
            }
            foreach ($groups as $gIdx => $grp) {
                $gType = (string)($grp['type'] ?? '1');
                $gAbbr = isset($grp['abbr']) && is_array($grp['abbr']) ? array_intersect($grp['abbr'], $allowedAbbr) : array();
                $gEmps = isset($grp['employees']) && is_array($grp['employees']) ? array_filter(array_map('intval', $grp['employees'])) : array();
                if ($gType === '1' && empty($gAbbr)) {
                    return $labelPrefix . 'Stage "' . $name . '", Group ' . ($gIdx + 1) . ': Select at least one position.';
                }
                if ($gType === '2' && empty($gEmps)) {
                    return $labelPrefix . 'Stage "' . $name . '", Group ' . ($gIdx + 1) . ': Select at least one employee.';
                }
            }
        }
    }

    $counts = array_count_values($stageNums);
    foreach ($counts as $c) {
        if ($c > 1) {
            return $labelPrefix . 'Duplicate stage numbers are not allowed.';
        }
    }
    $maxNo = max($stageNums);
    for ($k = 1; $k <= $maxNo; $k++) {
        if (!in_array($k, $stageNums, true)) {
            return $labelPrefix . 'Stage numbers must be sequential starting from 1 (missing stage ' . $k . ').';
        }
    }
    if (!empty($nonInAbbr)) {
        $pCounts = array_count_values($nonInAbbr);
        foreach ($pCounts as $abbr => $c) {
            if ($c > 1) {
                return $labelPrefix . 'Duplicate position (' . $abbr . ') is not allowed across stages.';
            }
        }
    }
    return '';
}

$totalStageCount = 0;
foreach ($ranges as $rIdx => $range) {
    $minAmt = isset($range['min_amt']) ? (float)$range['min_amt'] : 0;
    $maxAmt = isset($range['max_amt']) ? (float)$range['max_amt'] : 0;
    $prefix = '';
    if ($finStatus === '1' && $cashRangeReq === '1') {
        if ($minAmt < 0 || $maxAmt <= 0 || $maxAmt <= $minAmt) {
            mma_json_response(array('ok' => false, 'error' => 'Amount Range #' . ($rIdx + 1) . ': Max Amount must be greater than Min Amount (and positive).'), 422);
        }
        $prefix = 'Amount Range #' . ($rIdx + 1) . ' — ';
    }
    $stages = isset($range['stages']) && is_array($range['stages']) ? $range['stages'] : array();
    $err = mma_validate_stages_block($stages, $allowedAbbr, $prefix);
    if ($err !== '') {
        mma_json_response(array('ok' => false, 'error' => $err), 422);
    }
    $totalStageCount += count($stages);
}

$userId = mma_current_user_id();
$now = date('Y-m-d H:i:s');
$ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '';

mysqli_begin_transaction($con);
try {
    $insM = mma_db_exec(
        $con,
        "INSERT INTO module_approval_matrix
         (main_menu_id, parent_menu_id, menu_id, audit_req, priority_req, final_stage_req, financial_status, cash_range_req, created_by, created_on, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '1')",
        'iiisssssis',
        array($mainMenuId, $parentMenuId, $menuId, $auditReq, $priorityReq, $finalStage, $finStatus, $cashRangeReq, $userId, $now)
    );
    if (!$insM['ok'] || $insM['insert_id'] <= 0) {
        throw new Exception('Failed to create approval matrix header.');
    }
    $parentId = $insM['insert_id'];

    $remark = 'Create ' . $totalStageCount . ' No of Stages.';
    $insH = mma_db_exec(
        $con,
        "INSERT INTO module_approval_matrix_history_details
         (parent_id, aprvl_remark, total_stage, created_by, aprvl_message, created_on, ip_address)
         VALUES (?, ?, ?, ?, ?, ?, ?)",
        'isiisss',
        array($parentId, $remark, $totalStageCount, $userId, $aprvlMessage, $now, $ip)
    );
    if (!$insH['ok']) {
        throw new Exception('Failed to create history entry.');
    }

    foreach ($ranges as $range) {
        $minAmt = ($finStatus === '1' && $cashRangeReq === '1') ? (string)(float)$range['min_amt'] : '0';
        $maxAmt = ($finStatus === '1' && $cashRangeReq === '1') ? (string)(float)$range['max_amt'] : '0';
        foreach ($range['stages'] as $s) {
            $stageNo    = (int)$s['stage_no'];
            $stageName  = trim((string)$s['stage_name']);
            $isParallel = (int)$s['is_parallel'];
            $isFixed    = ($isParallel === 1) ? '1' : '0';
            $abbr       = strtoupper(trim((string)($s['abbr'] ?? '')));
            $message    = trim((string)($s['remarks'] ?? ''));
            $tat        = trim((string)($s['tat'] ?? ''));

            if ($isParallel === 2) {
                $empType = 'JP';
            } elseif ($isParallel === 3) {
                $empType = 'SP';
            } elseif ($isParallel === 4) {
                $empType = 'CP';
            } else {
                $empType = $abbr;
            }

            $insD = mma_db_exec(
                $con,
                "INSERT INTO module_approval_matrix_details
                 (parent_id, stage_no, stage, emp_type, empid, remarks, tat, status, min_amt, max_amt, is_fixed, is_parallel, created_on, created_by)
                 VALUES (?, ?, ?, ?, 0, ?, ?, '1', ?, ?, ?, ?, ?, ?)",
                'iisssssssisi',
                array($parentId, $stageNo, $stageName, $empType, $message, $tat, $minAmt, $maxAmt, $isFixed, $isParallel, $now, $userId)
            );
            if (!$insD['ok'] || $insD['insert_id'] <= 0) {
                throw new Exception('Failed to insert stage detail.');
            }
            $detailId = $insD['insert_id'];

            if ($isParallel === 0 || $isParallel === 1) {
                $emps = isset($s['employees']) && is_array($s['employees']) ? array_unique(array_filter(array_map('intval', $s['employees']))) : array();
                foreach ($emps as $eid) {
                    $insE = mma_db_exec(
                        $con,
                        "INSERT INTO module_approval_employee_details (main_parent_id, parent_id, stage_id, stage_name, emp_id, status)
                         VALUES (?, ?, ?, ?, ?, '1')",
                        'iiisi',
                        array($parentId, $detailId, $stageNo, $stageName, $eid)
                    );
                    if (!$insE['ok']) {
                        throw new Exception('Failed to insert stage employee.');
                    }
                }
            } elseif ($isParallel === 2 || $isParallel === 4) {
                $jpAbbr = isset($s['jp_abbr']) && is_array($s['jp_abbr']) ? array_unique(array_intersect($s['jp_abbr'], $allowedAbbr)) : array();
                foreach ($jpAbbr as $val) {
                    if ($val === 'IN') continue;
                    $insJ = mma_db_exec(
                        $con,
                        "INSERT INTO module_approval_matrix_jp_details (main_parent_id, parent_id, stage_id, stage_name, group_id, abbr_type, status)
                         VALUES (?, ?, ?, ?, 0, ?, '1')",
                        'iiiss',
                        array($parentId, $detailId, $stageNo, $stageName, $val)
                    );
                    if (!$insJ['ok']) {
                        throw new Exception('Failed to insert joint parallel position.');
                    }
                }
                $jpEmps = isset($s['employees']) && is_array($s['employees']) ? array_unique(array_filter(array_map('intval', $s['employees']))) : array();
                foreach ($jpEmps as $eid) {
                    $insJE = mma_db_exec(
                        $con,
                        "INSERT INTO module_approval_matrix_jp_details (main_parent_id, parent_id, stage_id, stage_name, group_id, abbr_type, emp_id, status)
                         VALUES (?, ?, ?, ?, 0, 'IN', ?, '1')",
                        'iiisi',
                        array($parentId, $detailId, $stageNo, $stageName, $eid)
                    );
                    if (!$insJE['ok']) {
                        throw new Exception('Failed to insert joint parallel employee.');
                    }
                }
            } elseif ($isParallel === 3) {
                foreach ($s['sp_groups'] as $gIdx => $grp) {
                    $groupNo = $gIdx + 1;
                    $gType = (string)($grp['type'] ?? '1');
                    if ($gType === '1') {
                        $gAbbr = isset($grp['abbr']) && is_array($grp['abbr']) ? array_unique(array_intersect($grp['abbr'], $allowedAbbr)) : array();
                        foreach ($gAbbr as $val) {
                            if ($val === 'IN') continue;
                            $insS = mma_db_exec(
                                $con,
                                "INSERT INTO module_approval_matrix_sp_details (main_parent_id, parent_id, stage_id, stage_name, group_id, abbr_type, status)
                                 VALUES (?, ?, ?, ?, ?, ?, '1')",
                                'iiisis',
                                array($parentId, $detailId, $stageNo, $stageName, $groupNo, $val)
                            );
                            if (!$insS['ok']) {
                                throw new Exception('Failed to insert sequence parallel position.');
                            }
                        }
                    } else {
                        $gEmps = isset($grp['employees']) && is_array($grp['employees']) ? array_unique(array_filter(array_map('intval', $grp['employees']))) : array();
                        foreach ($gEmps as $eid) {
                            $insSE = mma_db_exec(
                                $con,
                                "INSERT INTO module_approval_matrix_sp_details (main_parent_id, parent_id, stage_id, stage_name, group_id, abbr_type, emp_id, status)
                                 VALUES (?, ?, ?, ?, ?, 'IN', ?, '1')",
                                'iiisii',
                                array($parentId, $detailId, $stageNo, $stageName, $groupNo, $eid)
                            );
                            if (!$insSE['ok']) {
                                throw new Exception('Failed to insert sequence parallel employee.');
                            }
                        }
                    }
                }
            }
        }
    }

    mysqli_commit($con);
    mma_log_activity($con, 'Approval Matrix', 'master_module_approval/approval_view.php?id=' . $parentId, 'Added');
    mma_set_flash('success', 'Approval Matrix saved successfully with ' . $totalStageCount . ' stage(s).');
    mma_json_response(array('ok' => true, 'redirect' => 'approval_matrix.php', 'id' => $parentId));
} catch (Exception $ex) {
    mysqli_rollback($con);
    mma_log_error('approval_submit', $ex->getMessage());
    mma_json_response(array('ok' => false, 'error' => 'Failed to save approval matrix. No changes were committed.'), 500);
}
