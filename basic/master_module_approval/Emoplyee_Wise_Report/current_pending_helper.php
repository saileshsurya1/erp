<?php
require_once('approval_report_helper.php');
require_once('current_pending_menu_registry.php');
require_once('../../approvalmatrixfunction.php');

function ecpr_safeQuery($con, $sql)
{
    try {
        return @mysqli_query($con, $sql);
    } catch (Throwable $e) {
        return false;
    }
}


function ecpr_getExistingTables($con)
{
    $tables = array();
    $res = ecpr_safeQuery($con, "SHOW TABLES");
    if ($res) {
        while ($row = mysqli_fetch_row($res)) {
            $tName = strtolower(trim((string)$row[0]));
            if ($tName != '') {
                $tables[$tName] = true;
            }
        }
    }
    return $tables;
}


function ecpr_resolveMenuMetadata($con)
{
    $registry = ecpr_getMenuRegistry();
    $menuByLink = array();
    $matrixByMenuId = array();
    $stagesByMatrix = array();

    $menuRes = ecpr_safeQuery($con, "SELECT id, menu_nme, menu_link FROM master_menu WHERE menu_link IS NOT NULL AND menu_link != ''");
    if ($menuRes) {
        while ($row = mysqli_fetch_assoc($menuRes)) {
            $link = trim((string)$row['menu_link']);
            if ($link != '') {
                $menuByLink[$link] = $row;
                $menuByLink[strtolower($link)] = $row;
            }
        }
    }

    $matSql = "
        SELECT
            mam.id,
            mam.menu_id,
            mam.financial_status,
            mam.cash_range_req,
            m_main.menu_nme AS module_name,
            m_menu.menu_nme AS menu_name
        FROM module_approval_matrix mam
        LEFT JOIN master_menu m_main ON m_main.id = mam.main_menu_id
        LEFT JOIN master_menu m_menu ON m_menu.id = mam.menu_id
        WHERE COALESCE(mam.status, '1') != '0'
    ";
    $matRes = ecpr_safeQuery($con, $matSql);
    if ($matRes) {
        while ($row = mysqli_fetch_assoc($matRes)) {
            $mId = (int)$row['menu_id'];
            if ($mId > 0) {
                $matrixByMenuId[$mId] = $row;
            }
        }
    }

    $stgSql = "
        SELECT id, parent_id, stage_no, emp_type, is_parallel, min_amt, max_amt
        FROM module_approval_matrix_details
        WHERE status = '1'
        ORDER BY parent_id ASC, stage_no ASC, id ASC
    ";
    $stgRes = ecpr_safeQuery($con, $stgSql);
    if ($stgRes) {
        while ($row = mysqli_fetch_assoc($stgRes)) {
            $pId = (int)$row['parent_id'];
            if (!isset($stagesByMatrix[$pId])) {
                $stagesByMatrix[$pId] = array();
            }
            $stagesByMatrix[$pId][] = $row;
        }
    }

    $resolvedMenus = array();
    $menusByKey = array();
    $modulesMap = array();

    foreach ($registry as $item) {
        $url = trim((string)$item['url']);
        $menuId = 0;
        $menuName = $item['label'];
        $moduleName = $item['module'];

        if ($url != '') {
            if (isset($menuByLink[$url])) {
                $menuId = (int)$menuByLink[$url]['id'];
                if (!empty($menuByLink[$url]['menu_nme']) && strpos($item['key'], 'totalRateReq_type_') === false && strpos($item['key'], 'fin_hold_') === false) {
                    $menuName = trim((string)$menuByLink[$url]['menu_nme']);
                }
            } elseif (isset($menuByLink[strtolower($url)])) {
                $low = strtolower($url);
                $menuId = (int)$menuByLink[$low]['id'];
                if (!empty($menuByLink[$low]['menu_nme']) && strpos($item['key'], 'totalRateReq_type_') === false && strpos($item['key'], 'fin_hold_') === false) {
                    $menuName = trim((string)$menuByLink[$low]['menu_nme']);
                }
            }
        }

        if ($menuId > 0 && isset($matrixByMenuId[$menuId])) {
            if (!empty($matrixByMenuId[$menuId]['module_name'])) {
                $moduleName = trim((string)$matrixByMenuId[$menuId]['module_name']);
            }
            if (!empty($matrixByMenuId[$menuId]['menu_name']) && strpos($item['key'], 'totalRateReq_type_') === false && strpos($item['key'], 'fin_hold_') === false) {
                $menuName = trim((string)$matrixByMenuId[$menuId]['menu_name']);
            }
        }

        if ($item['key'] == 'othrPayReq') {
            $menuName = 'Payment Request - Others';
        } elseif ($item['key'] == 'securityPayReq') {
            $menuName = 'Payment Request - Security';
        } elseif ($item['key'] == 'pending_crdtr_supplier') {
            $menuName = 'Manage Creditor - Supplier';
        } elseif ($item['key'] == 'pending_crdtr_vendor') {
            $menuName = 'Manage Creditor - Vendor';
        } elseif ($item['key'] == 'pending_crdtr_transport') {
            $menuName = 'Manage Creditor - Transporter';
        } elseif ($item['key'] == 'pending_crdtr_other') {
            $menuName = 'Manage Creditor - Other Creditor';
        } elseif ($item['key'] == 'emplyCrLimtPendCunt') {
            $menuName = 'Employee Credit Limit (Special)';
        } elseif ($item['key'] == 'emplyCrLimtOverallPendCunt') {
            $menuName = 'Employee Credit Limit (Overall)';
        } elseif ($item['key'] == 'wfhappending') {
            $menuName = 'Work From Home (WFH)';
        } elseif ($item['key'] == 'wfhrecappending') {
            $menuName = 'WFH Reconcile';
        } elseif ($item['key'] == 'dpraprrelaxpending') {
            $menuName = 'DPR Relaxation Approval';
        } elseif ($item['key'] == 'dprcnclrelaxpending') {
            $menuName = 'DPR Relaxation Cancel';
        }

        $item['menu_id'] = $menuId;
        $item['module'] = $moduleName;
        $item['label'] = $menuName;

        $resolvedMenus[] = $item;
        $menusByKey[$item['key']] = $item;
        $modulesMap[$moduleName] = $moduleName;
    }

    $modulesList = array_values($modulesMap);
    sort($modulesList, SORT_STRING);

    return array(
        'menus'            => $resolvedMenus,
        'menus_by_key'     => $menusByKey,
        'modules'          => $modulesList,
        'matrix_by_menuid' => $matrixByMenuId,
        'stages_by_matrix' => $stagesByMatrix,
    );
}

/**
 * Preload all approval routing tables once in memory to avoid N*M SQL queries.
 */
function ecpr_loadRoutingCaches($con)
{
    $existingTables = ecpr_getExistingTables($con);

    $stageInEmp = array();
    $res = ecpr_safeQuery($con, "SELECT parent_id, emp_id FROM module_approval_employee_details");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $pId = (int)$r['parent_id'];
            $eId = (int)$r['emp_id'];
            if ($pId > 0 && $eId > 0) {
                if (!isset($stageInEmp[$pId])) {
                    $stageInEmp[$pId] = array();
                }
                $stageInEmp[$pId][$eId] = $eId;
            }
        }
    }

    $stageJp = array();
    $res = ecpr_safeQuery($con, "SELECT parent_id, abbr_type, emp_id FROM module_approval_matrix_jp_details");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $pId = (int)$r['parent_id'];
            if ($pId > 0) {
                if (!isset($stageJp[$pId])) {
                    $stageJp[$pId] = array();
                }
                $stageJp[$pId][] = array(
                    'abbr_type' => strtoupper(trim((string)$r['abbr_type'])),
                    'emp_id'    => (int)$r['emp_id'],
                );
            }
        }
    }

    $stageSp = array();
    $res = ecpr_safeQuery($con, "SELECT parent_id, group_id, abbr_type, emp_id FROM module_approval_matrix_sp_details WHERE status = '1' ORDER BY parent_id ASC, CAST(group_id AS UNSIGNED) ASC, group_id ASC, id ASC");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $pId = (int)$r['parent_id'];
            $gId = trim((string)$r['group_id']);
            if ($pId > 0 && $gId !== '') {
                if (!isset($stageSp[$pId])) {
                    $stageSp[$pId] = array();
                }
                if (!isset($stageSp[$pId][$gId])) {
                    $stageSp[$pId][$gId] = array();
                }
                $stageSp[$pId][$gId][] = array(
                    'abbr_type' => strtoupper(trim((string)$r['abbr_type'])),
                    'emp_id'    => (int)$r['emp_id'],
                );
            }
        }
    }

    $subprjToPrj = array();
    $res = ecpr_safeQuery($con, "SELECT id, pid FROM prj_subproject");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $subprjToPrj[(int)$r['id']] = (string)$r['pid'];
        }
    }

    $prjToOrg = array();
    $res = ecpr_safeQuery($con, "SELECT id, ptype_org FROM prj_project");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $prjToOrg[(int)$r['id']] = (string)$r['ptype_org'];
        }
    }

    $prjAssign = array();
    $res = ecpr_safeQuery($con, "SELECT prj_id, subprj_id, bsnsunit_id, zone_id, segment_id, factory_id FROM module_prj_assignment");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $key = trim((string)$r['prj_id']) . '|' . trim((string)$r['subprj_id']);
            if (!isset($prjAssign[$key])) {
                $prjAssign[$key] = array();
            }
            $prjAssign[$key][] = $r;
        }
    }

    $posByAbbrPos = array();
    $posByAbbrSubPrj = array();
    $posByOmOrgMenu = array();
    $res = ecpr_safeQuery($con, "SELECT abbreviation, position, sub_prj, menu_id, head_name FROM module_set_position");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $abbr = strtoupper(trim((string)$r['abbreviation']));
            $pos = trim((string)$r['position']);
            $sp = trim((string)$r['sub_prj']);
            $mId = (int)$r['menu_id'];
            $hId = (int)$r['head_name'];
            if ($abbr === '' || $hId <= 0) {
                continue;
            }
            if ($abbr === 'OM') {
                $omKey = $pos . '|' . $mId;
                $posByOmOrgMenu[$omKey][$hId] = $hId;
            } elseif ($abbr === 'PM' || $abbr === 'PI') {
                $posByAbbrSubPrj[$abbr . '|' . $sp][$hId] = $hId;
            } else {
                $posByAbbrPos[$abbr . '|' . $pos][$hId] = $hId;
            }
        }
    }

    $raMap = array();
    $res = ecpr_safeQuery($con, "SELECT emp_id, auth_dept, auth_emp_id FROM module_set_reporting_auth WHERE abbreviation = 'RA'");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $eId = trim((string)$r['emp_id']);
            $dId = trim((string)$r['auth_dept']);
            $aId = (int)$r['auth_emp_id'];
            if ($aId > 0) {
                $raMap[$eId . '|' . $dId][$aId] = $aId;
            }
        }
    }

    // Active employee department lookup matching getdeptid() + LM location lookup matching getEmpIdAprv('LM')
    $empDeptMap = array();
    $deptSql = "
        SELECT y.id AS emp_id, x.department_id
        FROM hr_employee_service_register x
        INNER JOIN mstr_emp y ON (x.ref_id = 0 AND x.emp_name = y.id) OR (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id)
        WHERE y.status = '1'
    ";
    $res = ecpr_safeQuery($con, $deptSql);
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $eId = (int)$r['emp_id'];
            if ($eId > 0 && !isset($empDeptMap[$eId])) {
                $empDeptMap[$eId] = (string)$r['department_id'];
            }
        }
    }

    $empLocMap = array();
    $locSql = "
        SELECT y.id AS emp_id, x.location_id
        FROM mstr_emp y
        INNER JOIN hr_employee_service_register x
            ON (y.mstr_ref_id = 0 AND x.emp_name = y.id) OR (y.mstr_ref_id <> 0 AND x.ref_id = y.mstr_ref_id)
    ";
    $res = ecpr_safeQuery($con, $locSql);
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $eId = (int)$r['emp_id'];
            if ($eId > 0 && !isset($empLocMap[$eId])) {
                $empLocMap[$eId] = (string)$r['location_id'];
            }
        }
    }

    return array(
        'existing_tables'   => $existingTables,
        'stage_in_emp'      => $stageInEmp,
        'stage_jp'          => $stageJp,
        'stage_sp'          => $stageSp,
        'subprj_to_prj'     => $subprjToPrj,
        'prj_to_org'        => $prjToOrg,
        'prj_assign'        => $prjAssign,
        'pos_by_abbr_pos'   => $posByAbbrPos,
        'pos_by_abbr_sp'    => $posByAbbrSubPrj,
        'pos_by_om_org_mnu' => $posByOmOrgMenu,
        'ra_map'            => $raMap,
        'emp_dept_map'      => $empDeptMap,
        'emp_loc_map'       => $empLocMap,
        'role_cache'        => array(),
    );
}

/**
 * Determine next stage row from cached matrix stages.
 */
function ecpr_findNextMatrixStage($stages, $stageNo, $financialStatus, $cashRange, $requestAmount)
{
    $stageNoNum = (float)$stageNo;
    $amtNum = (float)$requestAmount;
    $isCashRange = ((string)$financialStatus === '1' && (string)$cashRange === '1');

    $bestNext = null;
    $stageZero = null;

    foreach ($stages as $stg) {
        if ($isCashRange) {
            $minAmt = (float)$stg['min_amt'];
            $maxAmt = (float)$stg['max_amt'];
            if ($amtNum < $minAmt || $amtNum > $maxAmt) {
                continue;
            }
        }

        $sNo = (float)$stg['stage_no'];
        if ((string)$stg['stage_no'] === '0' && $stageZero === null) {
            $stageZero = $stg;
        }
        if ($sNo > $stageNoNum) {
            if ($bestNext === null || $sNo < (float)$bestNext['stage_no']) {
                $bestNext = $stg;
            }
        }
    }

    if ($bestNext !== null) {
        return $bestNext;
    }
    return $stageZero;
}

/**
 * In-memory equivalent of getEmpIdAprv($con, $empType, ...).
 */
function ecpr_resolveRoleApprovers(&$caches, $empType, $projectId, $subprojId, $deptId, $reqbyId, $orgnId, $menuId)
{
    $empType = strtoupper(trim((string)$empType));
    $projectId = trim((string)$projectId);
    $subprojId = trim((string)$subprojId);
    $deptId = trim((string)$deptId);
    $reqbyId = trim((string)$reqbyId);
    $orgnId = trim((string)$orgnId);
    $menuId = (int)$menuId;

    $cKey = $empType . '|' . $projectId . '|' . $subprojId . '|' . $deptId . '|' . $reqbyId . '|' . $orgnId . '|' . $menuId;
    if (isset($caches['role_cache'][$cKey])) {
        return $caches['role_cache'][$cKey];
    }

    $ids = array();

    if ($empType === 'BH' || $empType === 'ZH' || $empType === 'SM' || $empType === 'FM') {
        $colMap = array(
            'BH' => 'bsnsunit_id',
            'ZH' => 'zone_id',
            'SM' => 'segment_id',
            'FM' => 'factory_id',
        );
        $col = $colMap[$empType];
        $paKey = $projectId . '|' . $subprojId;
        if (isset($caches['prj_assign'][$paKey])) {
            foreach ($caches['prj_assign'][$paKey] as $pa) {
                $posId = trim((string)$pa[$col]);
                $lookup = $empType . '|' . $posId;
                if (isset($caches['pos_by_abbr_pos'][$lookup])) {
                    foreach ($caches['pos_by_abbr_pos'][$lookup] as $hId) {
                        $ids[$hId] = $hId;
                    }
                }
            }
        }
    } elseif ($empType === 'DH' || $empType === 'VH') {
        $lookup = $empType . '|' . $deptId;
        if (isset($caches['pos_by_abbr_pos'][$lookup])) {
            foreach ($caches['pos_by_abbr_pos'][$lookup] as $hId) {
                $ids[$hId] = $hId;
            }
        }
    } elseif ($empType === 'PM' || $empType === 'PI') {
        $lookup = $empType . '|' . $subprojId;
        if (isset($caches['pos_by_abbr_sp'][$lookup])) {
            foreach ($caches['pos_by_abbr_sp'][$lookup] as $hId) {
                $ids[$hId] = $hId;
            }
        }
    } elseif ($empType === 'RA') {
        $lookup = $reqbyId . '|' . $deptId;
        if (isset($caches['ra_map'][$lookup])) {
            foreach ($caches['ra_map'][$lookup] as $aId) {
                $ids[$aId] = $aId;
            }
        }
    } elseif ($empType === 'LM') {
        $reqInt = (int)$reqbyId;
        if ($reqInt > 0 && isset($caches['emp_loc_map'][$reqInt])) {
            $locId = $caches['emp_loc_map'][$reqInt];
            $lookup = 'LM|' . $locId;
            if (isset($caches['pos_by_abbr_pos'][$lookup])) {
                foreach ($caches['pos_by_abbr_pos'][$lookup] as $hId) {
                    $ids[$hId] = $hId;
                }
            }
        }
    } elseif ($empType === 'OM') {
        if ($orgnId !== '') {
            $omKey = $orgnId . '|' . $menuId;
            if (isset($caches['pos_by_om_org_mnu'][$omKey])) {
                foreach ($caches['pos_by_om_org_mnu'][$omKey] as $hId) {
                    $ids[$hId] = $hId;
                }
            }
        }
    }

    $caches['role_cache'][$cKey] = $ids;
    return $ids;
}

/**
 * Scan one matrix-backed approval menu using in-memory routing + batched history lookup.
 */
function ecpr_scanMatrixMenuCounts($con, $menuCfg, $meta, &$caches)
{
    $counts = array();
    $menuId = isset($menuCfg['menu_id']) ? (int)$menuCfg['menu_id'] : 0;
    if ($menuId <= 0 || !isset($meta['matrix_by_menuid'][$menuId])) {
        return $counts;
    }

    $table = trim((string)$menuCfg['table']);
    if ($table == '' || !isset($caches['existing_tables'][strtolower($table)])) {
        return $counts;
    }

    $field = trim((string)$menuCfg['field']);
    $field2 = trim((string)$menuCfg['field2']);
    $tblId = !empty($menuCfg['tblid']) ? trim((string)$menuCfg['tblid']) : 'id';
    $subPrjVar = trim((string)$menuCfg['sub_prjvar']);
    $crtEmpCol = trim((string)$menuCfg['crt_empid']);
    $historyTable = trim((string)$menuCfg['historytable']);
    $typeField = trim((string)$menuCfg['typefield']);
    $typeValue = trim((string)$menuCfg['typevalue']);
    $dtlsTable = trim((string)$menuCfg['dtlstable']);
    $dtlsRefCol = trim((string)$menuCfg['dtlsrefidcol']);
    $dtlsApprCol = trim((string)$menuCfg['dtlsapprovercol']);
    $dtlsStatCol = trim((string)$menuCfg['dtlsstatuscol']);
    $amntField = trim((string)$menuCfg['amntfield']);
    $stageHistCol = trim((string)$menuCfg['stageColNmHistory']);
    $orgCol = trim((string)$menuCfg['orgnid_nm']);
    $groupCol = trim((string)$menuCfg['group_id_nm']);
    $extraCond = isset($menuCfg['extra_cond']) ? (string)$menuCfg['extra_cond'] : '';
    $isOtherPay = ($menuCfg['mode'] === 'matrix_other');

    $matrix = $meta['matrix_by_menuid'][$menuId];
    $parentId = (int)$matrix['id'];
    $financialStatus = (string)$matrix['financial_status'];
    $cashRange = (string)$matrix['cash_range_req'];
    $stages = isset($meta['stages_by_matrix'][$parentId]) ? $meta['stages_by_matrix'][$parentId] : array();
    if (empty($stages)) {
        return $counts;
    }

    $where = "(" . $field . " = '2' OR " . $field . " = '0')";
    if ($typeField != '' && $typeValue != '') {
        $where .= " AND " . $typeField . " = '" . mysqli_real_escape_string($con, $typeValue) . "'";
    }
    if ($extraCond != '') {
        $where .= " " . $extraCond;
    }

    $res = ecpr_safeQuery($con, "SELECT * FROM `" . $table . "` WHERE " . $where);
    if (!$res || mysqli_num_rows($res) === 0) {
        return $counts;
    }

    $pendingRows = array();
    $refIdSet = array();
    $needHistory = false;

    while ($row = mysqli_fetch_object($res)) {
        $stageNo = isset($row->$field2) ? (string)$row->$field2 : '';
        $apvalStatus = isset($row->$field) ? (string)$row->$field : '';
        $refId = isset($row->$tblId) ? trim((string)$row->$tblId) : '';
        $requestAmount = ($amntField != '' && isset($row->$amntField)) ? (string)$row->$amntField : '';

        $nextStage = ecpr_findNextMatrixStage($stages, $stageNo, $financialStatus, $cashRange, $requestAmount);
        if (!$nextStage) {
            continue;
        }

        $empType = strtoupper(trim((string)$nextStage['emp_type']));
        $isParallel = trim((string)$nextStage['is_parallel']);
        if ($isParallel === '1' || $isParallel === '2' || $isParallel === '3' || $isParallel === '4' || $empType === 'SP' || $empType === 'CP') {
            $needHistory = true;
        }

        $subPrjId = ($subPrjVar != '' && isset($row->$subPrjVar)) ? (string)$row->$subPrjVar : '';
        $prjId = '';
        $orgnId = '';

        if ($subPrjVar != '') {
            $spInt = (int)$subPrjId;
            $prjId = isset($caches['subprj_to_prj'][$spInt]) ? $caches['subprj_to_prj'][$spInt] : '';
            if ($orgCol == '') {
                $pInt = (int)$prjId;
                $orgnId = isset($caches['prj_to_org'][$pInt]) ? $caches['prj_to_org'][$pInt] : '';
            } elseif (isset($row->$orgCol)) {
                $orgnId = (string)$row->$orgCol;
            }
        } else {
            if (!$isOtherPay && $orgCol != '' && isset($row->$orgCol)) {
                $orgVal = (string)$row->$orgCol;
                $orgnId = (empty(trim($orgVal)) || $orgVal === '0') ? ' ' : $orgVal;
            }
        }

        $creatBy = ($crtEmpCol != '' && isset($row->$crtEmpCol)) ? (string)$row->$crtEmpCol : '';

        $pendingRows[] = array(
            'ref_id'      => $refId,
            'stage_no'    => $stageNo,
            'status'      => $apvalStatus,
            'prj_id'      => $prjId,
            'subprj_id'   => $subPrjId,
            'orgn_id'     => $orgnId,
            'creat_by'    => $creatBy,
            'next_stage'  => $nextStage,
        );

        if ($refId !== '') {
            $refIdSet[$refId] = true;
        }
    }

    if (empty($pendingRows)) {
        return $counts;
    }

    // Batch fetch relevant history rows in chunks so parallel/JP/SP checks cost at most 1-2 queries per menu
    $histByRefStage = array();
    $canCheckDtls = (
        $needHistory &&
        !empty($refIdSet) &&
        $dtlsTable != '' &&
        $dtlsRefCol != '' &&
        $dtlsApprCol != '' &&
        $dtlsStatCol != '' &&
        isset($caches['existing_tables'][strtolower($dtlsTable)])
    );

    if ($canCheckDtls) {
        $allRefIds = array_keys($refIdSet);
        $chunks = array_chunk($allRefIds, 400);
        foreach ($chunks as $chunk) {
            $escapedRefs = array();
            foreach ($chunk as $rv) {
                $escapedRefs[] = "'" . mysqli_real_escape_string($con, $rv) . "'";
            }
            $refListSql = implode(',', $escapedRefs);
            $cols = "`" . $dtlsRefCol . "` AS href_id, `" . $dtlsApprCol . "` AS happr_id, `" . $dtlsStatCol . "` AS hstat";
            if ($stageHistCol != '') {
                $cols .= ", `" . $stageHistCol . "` AS hstage";
            }
            if ($groupCol != '') {
                $cols .= ", `" . $groupCol . "` AS hgroup";
            }
            $hSql = "SELECT $cols FROM `" . $dtlsTable . "` WHERE `" . $dtlsRefCol . "` IN ($refListSql) AND `" . $dtlsStatCol . "` IN ('99','97','92','91','1','2')";
            $hRes = ecpr_safeQuery($con, $hSql);
            if ($hRes) {
                while ($hRow = mysqli_fetch_assoc($hRes)) {
                    $rKey = trim((string)$hRow['href_id']);
                    $sKey = ($stageHistCol != '' && isset($hRow['hstage'])) ? trim((string)$hRow['hstage']) : '*';
                    if (!isset($histByRefStage[$rKey])) {
                        $histByRefStage[$rKey] = array();
                    }
                    if (!isset($histByRefStage[$rKey][$sKey])) {
                        $histByRefStage[$rKey][$sKey] = array();
                    }
                    $histByRefStage[$rKey][$sKey][] = array(
                        'emp_id' => (int)$hRow['happr_id'],
                        'status' => trim((string)$hRow['hstat']),
                        'group'  => isset($hRow['hgroup']) ? trim((string)$hRow['hgroup']) : '',
                    );
                }
            }
        }
    }

    foreach ($pendingRows as $pRow) {
        $nextStage = $pRow['next_stage'];
        $stageId = (int)$nextStage['id'];
        $empType = strtoupper(trim((string)$nextStage['emp_type']));
        $isParallel = trim((string)$nextStage['is_parallel']);
        $stageNo = $pRow['stage_no'];
        $refId = $pRow['ref_id'];
        $creatBy = $pRow['creat_by'];
        $deptId = '';
        if ($empType !== 'IN' && $creatBy !== '') {
            $cInt = (int)$creatBy;
            $deptId = isset($caches['emp_dept_map'][$cInt]) ? $caches['emp_dept_map'][$cInt] : '';
        }

        // Gather history entries matching this transaction (& stage if stageHistCol configured)
        $matchedHist = array();
        if (isset($histByRefStage[$refId])) {
            if ($stageHistCol != '') {
                if (isset($histByRefStage[$refId][$stageNo])) {
                    $matchedHist = $histByRefStage[$refId][$stageNo];
                }
            } else {
                foreach ($histByRefStage[$refId] as $sList) {
                    foreach ($sList as $hItem) {
                        $matchedHist[] = $hItem;
                    }
                }
            }
        }

        $pendingEmpIds = array();

        if ($empType === 'IN') {
            $allIn = isset($caches['stage_in_emp'][$stageId]) ? $caches['stage_in_emp'][$stageId] : array();
            if ($isParallel === '1') {
                $acted = array();
                foreach ($matchedHist as $h) {
                    if ($h['status'] === '99' || $h['status'] === '1' || $h['status'] === '2') {
                        $acted[$h['emp_id']] = true;
                    }
                }
                foreach ($allIn as $eId) {
                    if (!isset($acted[$eId])) {
                        $pendingEmpIds[$eId] = true;
                    }
                }
            } else {
                foreach ($allIn as $eId) {
                    $pendingEmpIds[$eId] = true;
                }
            }
        } elseif ($empType === 'JP') {
            if ($isParallel === '2') {
                $acted = array();
                foreach ($matchedHist as $h) {
                    if ($h['status'] === '92' || $h['status'] === '1' || $h['status'] === '2') {
                        $acted[$h['emp_id']] = true;
                    }
                }
                $jpEntries = isset($caches['stage_jp'][$stageId]) ? $caches['stage_jp'][$stageId] : array();
                foreach ($jpEntries as $entry) {
                    if ($entry['abbr_type'] === 'IN') {
                        $eId = (int)$entry['emp_id'];
                        if ($eId > 0 && !isset($acted[$eId])) {
                            $pendingEmpIds[$eId] = true;
                        }
                    } else {
                        $roleIds = ecpr_resolveRoleApprovers($caches, $entry['abbr_type'], $pRow['prj_id'], $pRow['subprj_id'], $deptId, $creatBy, ($pRow['orgn_id'] != '' ? $pRow['orgn_id'] : ''), $menuId);
                        foreach ($roleIds as $eId) {
                            if ($eId > 0 && !isset($acted[$eId])) {
                                $pendingEmpIds[$eId] = true;
                            }
                        }
                    }
                }
            } else {
                $roleIds = ecpr_resolveRoleApprovers($caches, $empType, $pRow['prj_id'], $pRow['subprj_id'], $deptId, $creatBy, $pRow['orgn_id'], $menuId);
                foreach ($roleIds as $eId) {
                    $pendingEmpIds[$eId] = true;
                }
            }
        } elseif ($empType === 'CP' || $isParallel === '4') {
            $actedCp = array();
            foreach ($matchedHist as $h) {
                if ($h['status'] === '97' || $h['status'] === '1' || $h['status'] === '2') {
                    $actedCp[$h['emp_id']] = true;
                }
            }
            $cpMembers = array();
            $cpEntries = isset($caches['stage_jp'][$stageId]) ? $caches['stage_jp'][$stageId] : array();
            foreach ($cpEntries as $entry) {
                if ($entry['abbr_type'] === 'IN') {
                    $eId = (int)$entry['emp_id'];
                    if ($eId > 0) {
                        $cpMembers[$eId] = true;
                    }
                } else {
                    $roleIds = ecpr_resolveRoleApprovers($caches, $entry['abbr_type'], $pRow['prj_id'], $pRow['subprj_id'], $deptId, $creatBy, ($pRow['orgn_id'] != '' ? $pRow['orgn_id'] : ''), $menuId);
                    foreach ($roleIds as $eId) {
                        if ($eId > 0) {
                            $cpMembers[$eId] = true;
                        }
                    }
                }
            }
            $cpApproved = false;
            foreach ($cpMembers as $eId => $_) {
                if (isset($actedCp[$eId])) {
                    $cpApproved = true;
                    break;
                }
            }
            if (!$cpApproved) {
                $pendingEmpIds = $cpMembers;
            }
        } elseif ($empType === 'SP' || $isParallel === '3') {
            $spGroups = isset($caches['stage_sp'][$stageId]) ? $caches['stage_sp'][$stageId] : array();
            foreach ($spGroups as $grpId => $grpRows) {
                $grpMembers = array();
                foreach ($grpRows as $spRow) {
                    if ($spRow['abbr_type'] === 'IN') {
                        if ((int)$spRow['emp_id'] > 0) {
                            $grpMembers[(int)$spRow['emp_id']] = true;
                        }
                    } else {
                        $roleIds = ecpr_resolveRoleApprovers($caches, $spRow['abbr_type'], $pRow['prj_id'], $pRow['subprj_id'], $deptId, $creatBy, $pRow['orgn_id'], $menuId);
                        foreach ($roleIds as $eId) {
                            $grpMembers[$eId] = true;
                        }
                    }
                }
                if (empty($grpMembers)) {
                    continue;
                }
                $groupApproved = false;
                foreach ($matchedHist as $h) {
                    if (($h['status'] === '91' || $h['status'] === '1' || $h['status'] === '2') && isset($grpMembers[$h['emp_id']])) {
                        if ($groupCol != '' && $h['group'] !== '' && $h['group'] !== '0') {
                            if ((string)$h['group'] === (string)$grpId) {
                                $groupApproved = true;
                                break;
                            }
                        } else {
                            $groupApproved = true;
                            break;
                        }
                    }
                }
                if (!$groupApproved) {
                    foreach ($grpMembers as $eId => $flag) {
                        $pendingEmpIds[$eId] = true;
                    }
                }
            }
        } else {
            $roleIds = ecpr_resolveRoleApprovers($caches, $empType, $pRow['prj_id'], $pRow['subprj_id'], $deptId, $creatBy, $pRow['orgn_id'], $menuId);
            foreach ($roleIds as $eId) {
                $pendingEmpIds[$eId] = true;
            }
        }

        foreach ($pendingEmpIds as $eId => $flag) {
            if ($eId > 0) {
                $counts[$eId] = isset($counts[$eId]) ? ($counts[$eId] + 1) : 1;
            }
        }
    }

    return $counts;
}

/**
 * Scan non-matrix / custom SQL menus across all employees in one pass.
 */
function ecpr_scanCustomMenuCounts($con, $menuCfg, $meta, &$caches)
{
    $counts = array();
    $mode = isset($menuCfg['mode']) ? (string)$menuCfg['mode'] : '';
    $tables = $caches['existing_tables'];

    if ($mode === 'sql_group') {
        $sql = isset($menuCfg['sql']) ? (string)$menuCfg['sql'] : '';
        if ($sql == '') {
            return $counts;
        }
        $res = ecpr_safeQuery($con, $sql);
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $eId = (int)$row['emp_id'];
                $cnt = (int)$row['cnt'];
                if ($eId > 0 && $cnt > 0) {
                    $counts[$eId] = (isset($counts[$eId]) ? $counts[$eId] : 0) + $cnt;
                }
            }
        }
        return $counts;
    }

    if ($mode === 'custom_leave') {
        if (!isset($tables['hr_leave_app'])) {
            return $counts;
        }
        $menuId = isset($menuCfg['menu_id']) ? (int)$menuCfg['menu_id'] : 0;
        if ($menuId <= 0) {
            $menuId = (int)getMenuById($con, 'hr/leave/leave_apply_list_all.php');
        }
        if ($menuId > 0 && isset($meta['matrix_by_menuid'][$menuId])) {
            $matrix = $meta['matrix_by_menuid'][$menuId];
            $stages = isset($meta['stages_by_matrix'][(int)$matrix['id']]) ? $meta['stages_by_matrix'][(int)$matrix['id']] : array();
            $sql = "SELECT x.first_approve_status, x.stage, x.created_by FROM hr_leave_app x JOIN mstr_emp z ON x.name = z.id JOIN hr_location y ON x.location = y.id JOIN hr_employee_service_register r ON x.srvc_id = r.id JOIN hr_department d ON r.department_id = d.id JOIN mstr_emp m ON r.reporting_person = m.id JOIN prj_organisation o ON r.org_nm = o.id WHERE x.first_approve_status IN ('0','2')";
            $res = ecpr_safeQuery($con, $sql);
            if ($res) {
                while ($fetch = mysqli_fetch_object($res)) {
                    $nextStage = ecpr_findNextMatrixStage($stages, $fetch->stage, $matrix['financial_status'], $matrix['cash_range_req'], '');
                    if (!$nextStage) {
                        continue;
                    }
                    $stageId = (int)$nextStage['id'];
                    $empType = strtoupper(trim((string)$nextStage['emp_type']));
                    $creatBy = (string)$fetch->created_by;
                    $deptId = ($empType !== 'IN' && isset($caches['emp_dept_map'][(int)$creatBy])) ? $caches['emp_dept_map'][(int)$creatBy] : '';

                    $finalIds = array();
                    if ($empType === 'IN') {
                        $allIn = isset($caches['stage_in_emp'][$stageId]) ? $caches['stage_in_emp'][$stageId] : array();
                        foreach ($allIn as $aid) {
                            $finalIds[(int)$aid] = true;
                        }
                    } else {
                        $roleIds = ecpr_resolveRoleApprovers($caches, $empType, '', '', $deptId, $creatBy, '', $menuId);
                        foreach ($roleIds as $aid) {
                            $finalIds[(int)$aid] = true;
                        }
                    }
                    if (isset($finalIds[545])) {
                        $finalIds[42] = true;
                    }
                    if (isset($finalIds[1])) {
                        $finalIds[42] = true;
                        $finalIds[895] = true;
                        $finalIds[12] = true;
                    }
                    foreach ($finalIds as $eId => $v) {
                        $counts[$eId] = isset($counts[$eId]) ? ($counts[$eId] + 1) : 1;
                    }
                }
            }
        }
        $holdRes = ecpr_safeQuery($con, "SELECT x.appr_by AS emp_id, COUNT(*) AS cnt FROM hr_leave_app x JOIN mstr_emp z ON x.name = z.id JOIN hr_location y ON x.location = y.id WHERE x.first_approve_status = '4' GROUP BY x.appr_by");
        if ($holdRes) {
            while ($hRow = mysqli_fetch_assoc($holdRes)) {
                $eId = (int)$hRow['emp_id'];
                if ($eId > 0) {
                    $counts[$eId] = (isset($counts[$eId]) ? $counts[$eId] : 0) + (int)$hRow['cnt'];
                }
            }
        }
        return $counts;
    }

    if ($mode === 'custom_job_order') {
        if (!isset($tables['prj_joborder_req'])) {
            return $counts;
        }
        $menuId = isset($menuCfg['menu_id']) ? (int)$menuCfg['menu_id'] : 0;
        if ($menuId <= 0) {
            $menuId = (int)getMenuById($con, 'project/panel/job_order_details/all_job_order_list.php?lo_type=pending');
        }
        if ($menuId > 0) {
            $sql = "SELECT x.id, x.app_status, x.stage, x.req_by, x.proj_id, d.sub_proj_id FROM prj_joborder_req x LEFT JOIN prj_joborder_req_dtls d ON d.uniqcode = x.uniqval WHERE x.status = '1' AND x.app_status IN ('0','2') GROUP BY x.uniqval";
            $res = ecpr_safeQuery($con, $sql);
            if ($res && isset($meta['matrix_by_menuid'][$menuId])) {
                $matrix = $meta['matrix_by_menuid'][$menuId];
                $stages = isset($meta['stages_by_matrix'][(int)$matrix['id']]) ? $meta['stages_by_matrix'][(int)$matrix['id']] : array();
                while ($fetch = mysqli_fetch_object($res)) {
                    $nextStage = ecpr_findNextMatrixStage($stages, $fetch->stage, $matrix['financial_status'], $matrix['cash_range_req'], '');
                    if (!$nextStage) {
                        continue;
                    }
                    $stageId = (int)$nextStage['id'];
                    $empType = strtoupper(trim((string)$nextStage['emp_type']));
                    $creatBy = (string)$fetch->req_by;
                    $deptId = ($empType !== 'IN' && isset($caches['emp_dept_map'][(int)$creatBy])) ? $caches['emp_dept_map'][(int)$creatBy] : '';
                    if ($empType === 'IN') {
                        $roleIds = isset($caches['stage_in_emp'][$stageId]) ? $caches['stage_in_emp'][$stageId] : array();
                    } else {
                        $roleIds = ecpr_resolveRoleApprovers($caches, $empType, $fetch->proj_id, $fetch->sub_proj_id, $deptId, $creatBy, '', $menuId);
                    }
                    foreach ($roleIds as $eId) {
                        $eId = (int)$eId;
                        if ($eId > 0) {
                            $counts[$eId] = isset($counts[$eId]) ? ($counts[$eId] + 1) : 1;
                        }
                    }
                }
            }
        }
        $holdRes = ecpr_safeQuery($con, "SELECT approve_by AS emp_id, COUNT(*) AS cnt FROM prj_joborder_req WHERE status = '1' AND app_status = '4' GROUP BY approve_by");
        if ($holdRes) {
            while ($hRow = mysqli_fetch_assoc($holdRes)) {
                $eId = (int)$hRow['emp_id'];
                if ($eId > 0) {
                    $counts[$eId] = (isset($counts[$eId]) ? $counts[$eId] : 0) + (int)$hRow['cnt'];
                }
            }
        }
        return $counts;
    }

    if ($mode === 'custom_order_receipt') {
        if (!isset($tables['prj_order']) || !isset($tables['prj_order_details'])) {
            return $counts;
        }
        $menuId = isset($menuCfg['menu_id']) ? (int)$menuCfg['menu_id'] : 0;
        if ($menuId <= 0) {
            $menuId = (int)getMenuById($con, 'project/panel/orderReceipt/view_orders.php');
        }
        if ($menuId > 0 && isset($meta['matrix_by_menuid'][$menuId])) {
            $matrix = $meta['matrix_by_menuid'][$menuId];
            $stages = isset($meta['stages_by_matrix'][(int)$matrix['id']]) ? $meta['stages_by_matrix'][(int)$matrix['id']] : array();
            $sql = "SELECT x.id, x.project_name, x.apprv_stage, x.approve_status, x.created_by, y.sp_name FROM prj_order x INNER JOIN prj_order_details y ON x.unique_id = y.unique_id WHERE x.status = '1' AND x.approve_status IN ('0','2')";
            $res = ecpr_safeQuery($con, $sql);
            if ($res) {
                while ($fetch = mysqli_fetch_object($res)) {
                    $nextStage = ecpr_findNextMatrixStage($stages, $fetch->apprv_stage, $matrix['financial_status'], $matrix['cash_range_req'], '');
                    if (!$nextStage) {
                        continue;
                    }
                    $stageId = (int)$nextStage['id'];
                    $empType = strtoupper(trim((string)$nextStage['emp_type']));
                    $creatBy = (string)$fetch->created_by;
                    $deptId = ($empType !== 'IN' && isset($caches['emp_dept_map'][(int)$creatBy])) ? $caches['emp_dept_map'][(int)$creatBy] : '';
                    if ($empType === 'IN') {
                        $roleIds = isset($caches['stage_in_emp'][$stageId]) ? $caches['stage_in_emp'][$stageId] : array();
                    } else {
                        $roleIds = ecpr_resolveRoleApprovers($caches, $empType, $fetch->project_name, $fetch->sp_name, $deptId, $creatBy, '', $menuId);
                    }
                    foreach ($roleIds as $eId) {
                        $eId = (int)$eId;
                        if ($eId > 0) {
                            $counts[$eId] = isset($counts[$eId]) ? ($counts[$eId] + 1) : 1;
                        }
                    }
                }
            }
        }
        $holdRes = ecpr_safeQuery($con, "SELECT x.approv_by AS emp_id, COUNT(*) AS cnt FROM prj_order x INNER JOIN prj_order_details y ON x.unique_id = y.unique_id WHERE x.status = '1' AND x.approve_status = '4' GROUP BY x.approv_by");
        if ($holdRes) {
            while ($hRow = mysqli_fetch_assoc($holdRes)) {
                $eId = (int)$hRow['emp_id'];
                if ($eId > 0) {
                    $counts[$eId] = (isset($counts[$eId]) ? $counts[$eId] : 0) + (int)$hRow['cnt'];
                }
            }
        }
        return $counts;
    }

    if ($mode === 'custom_tend_techbid') {
        if (!isset($tables['tend_techbid']) || !isset($tables['tend_final_approval'])) {
            return $counts;
        }
        $thStgEmp = 0;
        $mRes = ecpr_safeQuery($con, "SELECT thstgemp FROM tend_approval_matrix WHERE aprv_form = 'Tech Bidding' AND status = '1' LIMIT 1");
        if ($mRes) {
            $mObj = mysqli_fetch_object($mRes);
            if ($mObj && isset($mObj->thstgemp)) {
                $thStgEmp = (int)$mObj->thstgemp;
            }
        }
        $sql = "SELECT y.empid, y.aprvlstg FROM tend_techbid x INNER JOIN tend_final_approval y ON x.tndrnum = y.tndrnum AND x.id = y.fmid AND x.approval_stage = y.aprvlstg INNER JOIN mstr_emp m ON m.id = x.bidengg WHERE y.fmtype = 'Tech Bidding' AND x.bid_status != '2' AND (x.final_approval = '0' OR x.final_approval = '1') AND x.approval_stage != '4' AND y.status = '0' AND x.status = '1' AND m.status = '1'";
        $res = ecpr_safeQuery($con, $sql);
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $eId = (int)$row['empid'];
                if ($eId > 0 && $eId !== $thStgEmp) {
                    $counts[$eId] = isset($counts[$eId]) ? ($counts[$eId] + 1) : 1;
                }
                if ($eId === 1 && $thStgEmp !== 42) {
                    $counts[42] = isset($counts[42]) ? ($counts[42] + 1) : 1;
                }
            }
        }
        if ($thStgEmp > 0) {
            $eMatch = ($thStgEmp === 42) ? 1 : $thStgEmp;
            $sSql = "SELECT COUNT(*) AS cnt FROM tend_techbid x INNER JOIN tend_final_approval y ON x.tndrnum = y.tndrnum AND x.id = y.fmid AND x.approval_stage = y.aprvlstg INNER JOIN mstr_emp m ON m.id = x.bidengg WHERE y.fmtype = 'Tech Bidding' AND x.bid_status != '2' AND (x.final_approval = '0' OR x.final_approval = '1') AND y.aprvlstg IN ('3','4') AND y.status = '0' AND y.empid = '" . $eMatch . "' AND x.status = '1' AND m.status = '1'";
            $sRes = ecpr_safeQuery($con, $sSql);
            if ($sRes) {
                $sRow = mysqli_fetch_assoc($sRes);
                $sCnt = $sRow ? (int)$sRow['cnt'] : 0;
                if ($sCnt > 0) {
                    $counts[$thStgEmp] = (isset($counts[$thStgEmp]) ? $counts[$thStgEmp] : 0) + $sCnt;
                }
            }
        }
        return $counts;
    }

    if ($mode === 'custom_tend_costing') {
        if (!isset($tables['tend_costing']) || !isset($tables['tend_final_approval'])) {
            return $counts;
        }
        $sql = "SELECT y.empid AS emp_id, COUNT(*) AS cnt FROM tend_costing x INNER JOIN tend_final_approval y ON x.tndrnum = y.tndrnum AND x.id = y.fmid AND x.approval_stage = y.aprvlstg WHERE y.fmtype = 'Costing' AND x.final_approval = '0' AND y.status = '0' AND x.status = '1' GROUP BY y.empid";
        $res = ecpr_safeQuery($con, $sql);
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $eId = (int)$row['emp_id'];
                $cnt = (int)$row['cnt'];
                if ($eId > 0 && $cnt > 0) {
                    $counts[$eId] = isset($counts[$eId]) ? ($counts[$eId] + $cnt) : $cnt;
                    if ($eId === 1) {
                        $counts[42] = isset($counts[42]) ? ($counts[42] + $cnt) : $cnt;
                    }
                }
            }
        }
        return $counts;
    }

    if ($mode === 'custom_tend_testing') {
        if (!isset($tables['tend_testing']) || !isset($tables['tend_final_approval']) || !isset($tables['tend_techbid'])) {
            return $counts;
        }
        $sql = "SELECT y.empid AS emp_id, COUNT(*) AS cnt FROM tend_testing x INNER JOIN tend_final_approval y ON x.tndrnum = y.tndrnum AND x.id = y.fmid AND x.approval_stage = y.aprvlstg INNER JOIN tend_techbid z ON x.unique_code = z.unique_code WHERE y.fmtype = 'Testing' AND x.final_approval = '0' AND y.status = '0' AND x.status = '1' GROUP BY y.empid";
        $res = ecpr_safeQuery($con, $sql);
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $eId = (int)$row['emp_id'];
                $cnt = (int)$row['cnt'];
                if ($eId > 0 && $cnt > 0) {
                    $counts[$eId] = isset($counts[$eId]) ? ($counts[$eId] + $cnt) : $cnt;
                    if ($eId === 1) {
                        $counts[42] = isset($counts[42]) ? ($counts[42] + $cnt) : $cnt;
                    }
                }
            }
        }
        return $counts;
    }

    return $counts;
}

/**
 * Compute or load cached current pending approval counts for each employee per menu.
 */
function ecpr_computeCurrentPendingData($con, $scopeModule = '', $scopeMenuKey = '', $forceRefresh = false)
{
    if (session_id() == '') {
        session_start();
    }

    @set_time_limit(300);
    @ini_set('memory_limit', '512M');

    $scopeModule = trim((string)$scopeModule);
    $scopeMenuKey = trim((string)$scopeMenuKey);
    $cacheKey = $scopeModule . '|' . $scopeMenuKey;
    $ttlSeconds = 120;

    if (
        !$forceRefresh &&
        isset($_SESSION['ecpr_pending_cache'][$cacheKey]) &&
        isset($_SESSION['ecpr_pending_cache'][$cacheKey]['computed_at']) &&
        (time() - (int)$_SESSION['ecpr_pending_cache'][$cacheKey]['computed_at']) < $ttlSeconds
    ) {
        return $_SESSION['ecpr_pending_cache'][$cacheKey];
    }

    $meta = ecpr_resolveMenuMetadata($con);
    $caches = ecpr_loadRoutingCaches($con);

    $menuEmpCounts = array();
    $empMenuCounts = array();
    $menuTotals = array();

    foreach ($meta['menus'] as $menuCfg) {
        $mKey = $menuCfg['key'];
        if ($scopeMenuKey != '' && $mKey !== $scopeMenuKey) {
            continue;
        }
        if ($scopeModule != '' && $menuCfg['module'] !== $scopeModule) {
            continue;
        }

        if ($menuCfg['mode'] === 'matrix' || $menuCfg['mode'] === 'matrix_other') {
            $counts = ecpr_scanMatrixMenuCounts($con, $menuCfg, $meta, $caches);
        } else {
            $counts = ecpr_scanCustomMenuCounts($con, $menuCfg, $meta, $caches);
        }

        $menuTotal = 0;
        if (!empty($counts)) {
            $menuEmpCounts[$mKey] = $counts;
            foreach ($counts as $eId => $cnt) {
                $eId = (int)$eId;
                $cnt = (int)$cnt;
                if ($eId <= 0 || $cnt <= 0) {
                    continue;
                }
                if (!isset($empMenuCounts[$eId])) {
                    $empMenuCounts[$eId] = array();
                }
                $empMenuCounts[$eId][$mKey] = $cnt;
                $menuTotal += $cnt;
            }
        }
        $menuTotals[$mKey] = $menuTotal;
    }

    $result = array(
        'computed_at'     => time(),
        'refreshed_label' => date('d-m-Y h:i:s A'),
        'menus'           => $meta['menus'],
        'menus_by_key'    => $meta['menus_by_key'],
        'modules'         => $meta['modules'],
        'menu_emp_counts' => $menuEmpCounts,
        'emp_menu_counts' => $empMenuCounts,
        'menu_totals'     => $menuTotals,
    );

    if (!isset($_SESSION['ecpr_pending_cache'])) {
        $_SESSION['ecpr_pending_cache'] = array();
    }
    $_SESSION['ecpr_pending_cache'][$cacheKey] = $result;

    return $result;
}

/**
 * Comparator function for sorting employee current pending rows.
 */
$GLOBALS['ECPR_SORT_COL'] = 'total_pending';
$GLOBALS['ECPR_SORT_DIR'] = 'DESC';

function ecpr_compareEmployeePendingRows($a, $b)
{
    $sortCol = $GLOBALS['ECPR_SORT_COL'];
    $sortDir = $GLOBALS['ECPR_SORT_DIR'];

    if ($sortCol === 'fullname') {
        $cmp = strcasecmp((string)$a['fullname'], (string)$b['fullname']);
    } elseif ($sortCol === 'pending_menus') {
        $va = (int)$a['pending_menus'];
        $vb = (int)$b['pending_menus'];
        $cmp = ($va < $vb) ? -1 : (($va > $vb) ? 1 : 0);
    } else {
        $va = (int)$a['total_pending'];
        $vb = (int)$b['total_pending'];
        $cmp = ($va < $vb) ? -1 : (($va > $vb) ? 1 : 0);
    }

    if ($cmp === 0) {
        return strcasecmp((string)$a['fullname'], (string)$b['fullname']);
    }
    return ($sortDir === 'ASC') ? $cmp : -$cmp;
}

/**
 * Build filtered employee rows with menu-wise current pending breakdown.
 */
function ecpr_getEmployeePendingRows($con, $filters, $pendingData)
{
    $empIdFilter = isset($filters['emp_id']) ? trim((string)$filters['emp_id']) : '';
    $deptIdFilter = isset($filters['dept_id']) ? trim((string)$filters['dept_id']) : '';
    $empStatusFilter = isset($filters['emp_status']) ? trim((string)$filters['emp_status']) : '1';
    $moduleFilter = isset($filters['module_name']) ? trim((string)$filters['module_name']) : '';
    $menuKeyFilter = isset($filters['menu_key']) ? trim((string)$filters['menu_key']) : '';
    $pendingFilter = isset($filters['pending_filter']) ? trim((string)$filters['pending_filter']) : 'all';
    $search = isset($filters['search']) ? trim((string)$filters['search']) : '';
    $sortCol = isset($filters['sort_col']) ? trim((string)$filters['sort_col']) : 'total_pending';
    $sortDir = (isset($filters['sort_dir']) && strtoupper((string)$filters['sort_dir']) === 'ASC') ? 'ASC' : 'DESC';

    $whereParts = array("1=1");
    if ($empIdFilter != '' && $empIdFilter !== 'all') {
        $whereParts[] = "e.id = " . (int)$empIdFilter;
    }
    if ($empStatusFilter != '' && $empStatusFilter !== 'all') {
        $whereParts[] = "e.status = '" . mysqli_real_escape_string($con, $empStatusFilter) . "'";
    }
    if ($deptIdFilter != '' && $deptIdFilter !== 'all') {
        $whereParts[] = "sr.department_id = " . (int)$deptIdFilter;
    }
    $whereSql = implode(' AND ', $whereParts);

    $empSql = "
        SELECT
            e.id,
            e.fullname,
            e.designation,
            e.contact,
            e.uemail,
            e.status,
            MAX(sr.employee_id) AS employee_code,
            MAX(sr.position) AS hr_position,
            MAX(sr.department_id) AS department_id,
            MAX(d.dept_name) AS dept_name
        FROM mstr_emp e
        LEFT JOIN hr_employee_service_register sr
            ON ((sr.ref_id = 0 AND sr.emp_name = e.id) OR (sr.ref_id <> 0 AND e.mstr_ref_id = sr.ref_id))
        LEFT JOIN hr_department d ON sr.department_id = d.id
        WHERE $whereSql
        GROUP BY e.id, e.fullname, e.designation, e.contact, e.uemail, e.status
        ORDER BY e.fullname ASC
    ";

    $menusByKey = $pendingData['menus_by_key'];
    $empMenuCounts = $pendingData['emp_menu_counts'];
    $rows = array();

    $empRes = ecpr_safeQuery($con, $empSql);
    if ($empRes) {
        while ($emp = mysqli_fetch_assoc($empRes)) {
            $eId = (int)$emp['id'];
            $eDeptId = isset($emp['department_id']) ? (string)$emp['department_id'] : '';

            $rawMenuMap = isset($empMenuCounts[$eId]) ? $empMenuCounts[$eId] : array();
            $filteredMenuMap = array();
            $totalPending = 0;

            foreach ($rawMenuMap as $mKey => $cnt) {
                $cnt = (int)$cnt;
                if ($cnt <= 0 || !isset($menusByKey[$mKey])) {
                    continue;
                }
                $mInfo = $menusByKey[$mKey];
                if ($moduleFilter != '' && $mInfo['module'] !== $moduleFilter) {
                    continue;
                }
                if ($menuKeyFilter != '' && $mKey !== $menuKeyFilter) {
                    continue;
                }
                $filteredMenuMap[$mKey] = $cnt;
                $totalPending += $cnt;
            }

            arsort($filteredMenuMap);
            $pendingMenusCount = count($filteredMenuMap);

            if ($pendingFilter === 'has_pending' && $totalPending <= 0) {
                continue;
            }
            if ($pendingFilter === 'zero_pending' && $totalPending > 0) {
                continue;
            }

            $empCodeStr = isset($emp['employee_code']) ? trim((string)$emp['employee_code']) : '';
            $empDesigStr = isset($emp['hr_position']) && trim((string)$emp['hr_position']) != ''
                ? trim((string)$emp['hr_position'])
                : (isset($emp['designation']) ? trim((string)$emp['designation']) : '');
            $empDeptStr = isset($emp['dept_name']) ? trim((string)$emp['dept_name']) : '';
            $empEmailStr = isset($emp['uemail']) ? trim((string)$emp['uemail']) : '';
            $empContactStr = isset($emp['contact']) ? trim((string)$emp['contact']) : '';

            if ($search != '') {
                $breakdownSearchParts = array();
                foreach ($filteredMenuMap as $mKey => $cnt) {
                    if (isset($menusByKey[$mKey])) {
                        $breakdownSearchParts[] = $menusByKey[$mKey]['module'] . ' ' . $menusByKey[$mKey]['label'];
                    }
                }
                $haystack = implode(' ', array(
                    (string)$emp['fullname'],
                    $empCodeStr,
                    $empDesigStr,
                    $empDeptStr,
                    $empEmailStr,
                    $empContactStr,
                    implode(' ', $breakdownSearchParts),
                ));
                if (stripos($haystack, $search) === false) {
                    continue;
                }
            }

            $rows[] = array(
                'id'            => $eId,
                'employee_code' => $empCodeStr,
                'fullname'      => trim((string)$emp['fullname']),
                'designation'   => $empDesigStr,
                'dept_id'       => $eDeptId,
                'dept_name'     => $empDeptStr,
                'email'         => $empEmailStr,
                'mobile'        => $empContactStr,
                'status'        => (string)$emp['status'],
                'pending_menus' => $pendingMenusCount,
                'total_pending' => $totalPending,
                'menu_counts'   => $filteredMenuMap,
            );
        }
    }

    $GLOBALS['ECPR_SORT_COL'] = $sortCol;
    $GLOBALS['ECPR_SORT_DIR'] = $sortDir;
    usort($rows, 'ecpr_compareEmployeePendingRows');

    return $rows;
}

/**
 * Format menu-wise breakdown as plain text (for Excel/CSV).
 */
function ecpr_formatMenuBreakdownText($menuCounts, $menusByKey)
{
    if (empty($menuCounts)) {
        return '-';
    }
    $parts = array();
    foreach ($menuCounts as $mKey => $cnt) {
        if (!isset($menusByKey[$mKey])) {
            continue;
        }
        $m = $menusByKey[$mKey];
        $parts[] = $m['module'] . ' - ' . $m['label'] . ': ' . (int)$cnt;
    }
    return !empty($parts) ? implode(' | ', $parts) : '-';
}

/**
 * Format menu-wise breakdown as compact HTML badges (for table & PDF).
 */
function ecpr_formatMenuBreakdownHtml($menuCounts, $menusByKey, $empId = 0, $maxBadges = 6)
{
    if (empty($menuCounts)) {
        return '<span class="text-muted">-</span>';
    }
    $parts = array();
    $shown = 0;
    $totalItems = count($menuCounts);

    foreach ($menuCounts as $mKey => $cnt) {
        if ($maxBadges > 0 && $shown >= $maxBadges) {
            break;
        }
        if (!isset($menusByKey[$mKey])) {
            continue;
        }
        $m = $menusByKey[$mKey];
        $labelText = htmlspecialchars($m['module'] . ' - ' . $m['label']);
        $parts[] = '<span class="label label-info" style="display:inline-block;margin:1px 2px;font-size:11px;white-space:normal;text-align:left;">' . $labelText . ' <b>(' . (int)$cnt . ')</b></span>';
        $shown++;
    }

    if ($maxBadges > 0 && $totalItems > $maxBadges) {
        $remaining = $totalItems - $maxBadges;
        $viewHref = 'employee_wise_current_pending_view.php?emp_id=' . (int)$empId;
        $parts[] = '<a href="' . $viewHref . '" class="label label-default" style="display:inline-block;margin:1px 2px;font-size:11px;">+' . $remaining . ' more</a>';
    }

    return implode(' ', $parts);
}

/**
 * Build menu-wise rows for a single employee (used in detail view & view exports).
 */
$GLOBALS['ECPR_VIEW_SORT_COL'] = 'pending_count';
$GLOBALS['ECPR_VIEW_SORT_DIR'] = 'DESC';

function ecpr_compareEmployeeViewMenuRows($a, $b)
{
    $sortCol = $GLOBALS['ECPR_VIEW_SORT_COL'];
    $sortDir = $GLOBALS['ECPR_VIEW_SORT_DIR'];

    if ($sortCol === 'module') {
        $cmp = strcasecmp((string)$a['module'], (string)$b['module']);
    } elseif ($sortCol === 'menu_name') {
        $cmp = strcasecmp((string)$a['label'], (string)$b['label']);
    } else {
        $va = (int)$a['pending_count'];
        $vb = (int)$b['pending_count'];
        $cmp = ($va < $vb) ? -1 : (($va > $vb) ? 1 : 0);
    }

    if ($cmp === 0) {
        $mCmp = strcasecmp((string)$a['module'], (string)$b['module']);
        if ($mCmp !== 0) {
            return $mCmp;
        }
        return strcasecmp((string)$a['label'], (string)$b['label']);
    }
    return ($sortDir === 'ASC') ? $cmp : -$cmp;
}

function ecpr_getEmployeeMenuWiseRows($empId, $filters, $pendingData)
{
    $empId = (int)$empId;
    $moduleFilter = isset($filters['module_name']) ? trim((string)$filters['module_name']) : '';
    $pendingOnly = isset($filters['pending_filter']) ? trim((string)$filters['pending_filter']) : 'has_pending';
    $search = isset($filters['search']) ? trim((string)$filters['search']) : '';
    $sortCol = isset($filters['sort_col']) ? trim((string)$filters['sort_col']) : 'pending_count';
    $sortDir = (isset($filters['sort_dir']) && strtoupper((string)$filters['sort_dir']) === 'ASC') ? 'ASC' : 'DESC';

    $empCounts = isset($pendingData['emp_menu_counts'][$empId]) ? $pendingData['emp_menu_counts'][$empId] : array();
    $rows = array();

    foreach ($pendingData['menus'] as $menu) {
        $mKey = $menu['key'];
        $cnt = isset($empCounts[$mKey]) ? (int)$empCounts[$mKey] : 0;

        if ($moduleFilter != '' && $menu['module'] !== $moduleFilter) {
            continue;
        }
        if ($pendingOnly === 'has_pending' && $cnt <= 0) {
            continue;
        }
        if ($pendingOnly === 'zero_pending' && $cnt > 0) {
            continue;
        }
        if ($search != '') {
            $haystack = $menu['module'] . ' ' . $menu['label'] . ' ' . $menu['url'] . ' ' . (string)$menu['menu_id'];
            if (stripos($haystack, $search) === false) {
                continue;
            }
        }

        $rows[] = array(
            'key'           => $mKey,
            'menu_id'       => (int)$menu['menu_id'],
            'module'        => $menu['module'],
            'label'         => $menu['label'],
            'url'           => $menu['url'],
            'pending_count' => $cnt,
        );
    }

    $GLOBALS['ECPR_VIEW_SORT_COL'] = $sortCol;
    $GLOBALS['ECPR_VIEW_SORT_DIR'] = $sortDir;
    usort($rows, 'ecpr_compareEmployeeViewMenuRows');

    return $rows;
}
