<?php
/**
 * Secure Transactional Approval Matrix Update Handler (Edit)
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

$parentId     = isset($data['aprid']) ? (int)$data['aprid'] : 0;
$auditReq     = (isset($data['audit_req']) && in_array((string)$data['audit_req'], array('0', '1'), true)) ? (string)$data['audit_req'] : '0';
$priorityReq  = (isset($data['priority_req']) && in_array((string)$data['priority_req'], array('0', '1', '2', '3'), true)) ? (string)$data['priority_req'] : '0';
$finalStage   = (isset($data['final_stage_req']) && in_array((string)$data['final_stage_req'], array('0', '1'), true)) ? (string)$data['final_stage_req'] : '0';
$finStatus    = (isset($data['financial_status']) && in_array((string)$data['financial_status'], array('0', '1'), true)) ? (string)$data['financial_status'] : '0';
$cashRangeReq = ($finStatus === '1' && isset($data['cash_range_req']) && (string)$data['cash_range_req'] === '1') ? '1' : '0';
$aprvlMessage = trim((string)($data['aprvl_message'] ?? ''));

if ($parentId <= 0) {
    mma_json_response(array('ok' => false, 'error' => 'Invalid approval matrix ID.'), 400);
}
$exists = mma_db_one($con, "SELECT id FROM module_approval_matrix WHERE id = ? LIMIT 1", 'i', array($parentId));
if (!$exists) {
    mma_json_response(array('ok' => false, 'error' => 'Approval matrix record not found.'), 404);
}

$allowedAbbr = array('BH', 'ZH', 'DH', 'VH', 'PM', 'PI', 'IN', 'RA', 'SM', 'FM', 'LM', 'OM');
$ranges = isset($data['ranges']) && is_array($data['ranges']) ? $data['ranges'] : array();
if (empty($ranges)) {
    mma_json_response(array('ok' => false, 'error' => 'Please configure at least one approval stage.'), 422);
}

// Validate all blocks strictly before touching DB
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
    if (empty($stages)) {
        mma_json_response(array('ok' => false, 'error' => $prefix . 'At least one stage is required.'), 422);
    }

    $stageNums = array();
    $nonInAbbr = array();
    foreach ($stages as $sIdx => $s) {
        $num = isset($s['stage_no']) ? (int)$s['stage_no'] : 0;
        $name = trim((string)($s['stage_name'] ?? ''));
        $isParallel = isset($s['is_parallel']) ? (int)$s['is_parallel'] : 0;
        $abbr = strtoupper(trim((string)($s['abbr'] ?? '')));

        if ($num < 1 || $num > 20) {
            mma_json_response(array('ok' => false, 'error' => $prefix . 'Stage #' . ($sIdx + 1) . ': Stage number must be between 1 and 20.'), 422);
        }
        if ($name === '' || mma_strlen($name) > 150) {
            mma_json_response(array('ok' => false, 'error' => $prefix . 'Stage #' . ($sIdx + 1) . ': Stage name is required (max 150 chars).'), 422);
        }
        if (!in_array($isParallel, array(0, 1, 2, 3, 4), true)) {
            mma_json_response(array('ok' => false, 'error' => $prefix . 'Stage #' . ($sIdx + 1) . ': Invalid approval mode.'), 422);
        }
        $stageNums[] = $num;

        if ($isParallel === 0 || $isParallel === 1) {
            if (!in_array($abbr, $allowedAbbr, true)) {
                mma_json_response(array('ok' => false, 'error' => $prefix . 'Stage "' . $name . '": Select a valid Position.'), 422);
            }
            if ($abbr !== 'IN') {
                $nonInAbbr[] = $abbr;
            } else {
                $emps = isset($s['employees']) && is_array($s['employees']) ? array_filter(array_map('intval', $s['employees'])) : array();
                if (empty($emps)) {
                    mma_json_response(array('ok' => false, 'error' => $prefix . 'Stage "' . $name . '": Select at least one Individual employee.'), 422);
                }
            }
        } elseif ($isParallel === 2 || $isParallel === 4) {
            $jpAbbr = isset($s['jp_abbr']) && is_array($s['jp_abbr']) ? array_intersect($s['jp_abbr'], $allowedAbbr) : array();
            $jpEmps = isset($s['employees']) && is_array($s['employees']) ? array_filter(array_map('intval', $s['employees'])) : array();
            if (empty($jpAbbr) && empty($jpEmps)) {
                mma_json_response(array('ok' => false, 'error' => $prefix . 'Stage "' . $name . '": Select at least one position or employee.'), 422);
            }
        } elseif ($isParallel === 3) {
            $groups = isset($s['sp_groups']) && is_array($s['sp_groups']) ? $s['sp_groups'] : array();
            if (empty($groups)) {
                mma_json_response(array('ok' => false, 'error' => $prefix . 'Stage "' . $name . '": Add at least one Sequence Parallel group.'), 422);
            }
            foreach ($groups as $gIdx => $grp) {
                $gType = (string)($grp['type'] ?? '1');
                $gAbbr = isset($grp['abbr']) && is_array($grp['abbr']) ? array_intersect($grp['abbr'], $allowedAbbr) : array();
                $gEmps = isset($grp['employees']) && is_array($grp['employees']) ? array_filter(array_map('intval', $grp['employees'])) : array();
                if ($gType === '1' && empty($gAbbr)) {
                    mma_json_response(array('ok' => false, 'error' => $prefix . 'Stage "' . $name . '", Group ' . ($gIdx + 1) . ': Select at least one position.'), 422);
                }
                if ($gType === '2' && empty($gEmps)) {
                    mma_json_response(array('ok' => false, 'error' => $prefix . 'Stage "' . $name . '", Group ' . ($gIdx + 1) . ': Select at least one employee.'), 422);
                }
            }
        }
    }

    $counts = array_count_values($stageNums);
    foreach ($counts as $c) {
        if ($c > 1) {
            mma_json_response(array('ok' => false, 'error' => $prefix . 'Duplicate stage numbers are not allowed.'), 422);
        }
    }
    $maxNo = max($stageNums);
    for ($k = 1; $k <= $maxNo; $k++) {
        if (!in_array($k, $stageNums, true)) {
            mma_json_response(array('ok' => false, 'error' => $prefix . 'Stage numbers must be sequential starting from 1 (missing stage ' . $k . ').'), 422);
        }
    }
    $totalStageCount += count($stages);
}

$userId = mma_current_user_id();
$now = date('Y-m-d H:i:s');
$ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '';

mysqli_begin_transaction($con);
try {
    $updM = mma_db_exec(
        $con,
        "UPDATE module_approval_matrix
         SET audit_req = ?, priority_req = ?, final_stage_req = ?, financial_status = ?, cash_range_req = ?
         WHERE id = ?",
        'sssssi',
        array($auditReq, $priorityReq, $finalStage, $finStatus, $cashRangeReq, $parentId)
    );
    if (!$updM['ok']) {
        throw new Exception('Failed to update matrix header.');
    }

    // Replace detail rows atomically inside the transaction
    mma_db_exec($con, "DELETE FROM module_approval_employee_details WHERE main_parent_id = ?", 'i', array($parentId));
    mma_db_exec($con, "DELETE FROM module_approval_matrix_jp_details WHERE main_parent_id = ?", 'i', array($parentId));
    mma_db_exec($con, "DELETE FROM module_approval_matrix_sp_details WHERE main_parent_id = ?", 'i', array($parentId));
    $delD = mma_db_exec($con, "DELETE FROM module_approval_matrix_details WHERE parent_id = ?", 'i', array($parentId));
    if (!$delD['ok']) {
        throw new Exception('Failed to clear previous stages.');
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
                throw new Exception('Failed to insert updated stage.');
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
                        throw new Exception('Failed to insert updated employee.');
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
                        throw new Exception('Failed to insert updated JP position.');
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
                        throw new Exception('Failed to insert updated JP employee.');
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
                                throw new Exception('Failed to insert updated SP position.');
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
                                throw new Exception('Failed to insert updated SP employee.');
                            }
                        }
                    }
                }
            }
        }
    }

    $remark = 'Updated ' . $totalStageCount . ' No of Stages.';
    $insH = mma_db_exec(
        $con,
        "INSERT INTO module_approval_matrix_history_details
         (parent_id, aprvl_remark, total_stage, created_by, aprvl_message, created_on, ip_address)
         VALUES (?, ?, ?, ?, ?, ?, ?)",
        'isiisss',
        array($parentId, $remark, $totalStageCount, $userId, $aprvlMessage, $now, $ip)
    );
    if (!$insH['ok']) {
        throw new Exception('Failed to insert history entry.');
    }

    mysqli_commit($con);
    mma_log_activity($con, 'Approval Matrix', 'master_module_approval/approval_view.php?id=' . $parentId, 'Update');
    mma_set_flash('success', 'Approval Matrix updated successfully with ' . $totalStageCount . ' stage(s).');
    mma_json_response(array('ok' => true, 'redirect' => 'approval_matrix.php', 'id' => $parentId));
} catch (Exception $ex) {
    mysqli_rollback($con);
    mma_log_error('approvaledit_submit', $ex->getMessage());
    mma_json_response(array('ok' => false, 'error' => 'Failed to update approval matrix. Previous configuration was preserved.'), 500);
}
