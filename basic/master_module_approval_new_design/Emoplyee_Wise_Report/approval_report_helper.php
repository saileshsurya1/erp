<?php
function ewar_getPositionCatalog($con)
{
    $positions = array(
        'IN' => 'Individual',
        'RA' => 'Reporting Authority',
        'DH' => 'Department Head',
        'VH' => 'Vertical Head',
        'PM' => 'Project Manager',
        'PI' => 'Project Incharge',
        'BH' => 'Business Unit Head',
        'ZH' => 'Zonal Head',
        'SM' => 'Segment Manager',
        'FM' => 'Factory Manager',
        'LM' => 'Location Manager',
        'OM' => 'Organisation Manager',
    );

    $sql = "SELECT position_type, position_name FROM module_approval_position_details ORDER BY position_type ASC";
    $res = mysqli_query($con, $sql);
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $code = strtoupper(trim((string)$row['position_type']));
            $name = trim((string)$row['position_name']);
            if ($code != '' && $name != '' && !isset($positions[$code])) {
                $positions[$code] = $name;
            }
        }
    }

    return $positions;
}

function ewar_getApprovalTypeCatalog()
{
    return array(
        'IND_NP'   => 'Individual (Non-Parallel)',
        'PARALLEL' => 'Parallel',
        'POS_NP'   => 'Non-Parallel Position',
        'JP'       => 'Joint Parallel',
        'SP'       => 'Sequence Parallel',
        'CP'       => 'Common Parallel',
    );
}

function ewar_formatStageNumber($stageNo)
{
    $n = (int)$stageNo;
    if ($n === 0) {
        return 'Final Stage';
    } elseif ($n === 1) {
        return '1st Stage';
    } elseif ($n === 2) {
        return '2nd Stage';
    } elseif ($n === 3) {
        return '3rd Stage';
    }
    return $n . 'th Stage';
}

function ewar_formatEmpStatusLabel($status)
{
    $s = (string)$status;
    if ($s === '1') {
        return 'Active';
    } elseif ($s === '2') {
        return 'Blocked';
    } elseif ($s === '0') {
        return 'Inactive / Resigned';
    }
    return 'Unknown';
}

/**
 * Load all approval matrices, stages, employee mappings, and assigned positions/authorities.
 */
function ewar_loadApprovalContext($con)
{
    $positions = ewar_getPositionCatalog($con);
    $empPositions = array();
    $empHeldRows = array();

    // 1. Load module_set_position with scope display names
    $posSql = "
        SELECT
            msp.id,
            msp.abbreviation,
            msp.position,
            msp.sub_prj,
            msp.menu_id,
            msp.head_name,
            msp.created_on,
            cby.fullname AS created_by_name,
            bu.unit_name,
            zn.zone_name,
            dp.dept_name,
            pr.pname,
            sp.spname,
            sg.segment_name,
            fc.factory_name,
            lc.lname,
            og.organisation,
            mm.menu_nme AS om_menu_name
        FROM module_set_position msp
        LEFT JOIN mstr_emp cby ON msp.created_by = cby.id
        LEFT JOIN module_bsns_unit bu ON msp.abbreviation = 'BH' AND msp.position = bu.id
        LEFT JOIN module_zone zn ON msp.abbreviation = 'ZH' AND msp.position = zn.id
        LEFT JOIN hr_department dp ON msp.abbreviation IN ('DH', 'VH') AND msp.position = dp.id
        LEFT JOIN prj_project pr ON msp.abbreviation IN ('PM', 'PI') AND msp.position = pr.id
        LEFT JOIN prj_subproject sp ON msp.abbreviation IN ('PM', 'PI') AND msp.sub_prj = sp.id
        LEFT JOIN module_segment sg ON msp.abbreviation = 'SM' AND msp.position = sg.id
        LEFT JOIN crmwtp_factory fc ON msp.abbreviation = 'FM' AND msp.position = fc.id
        LEFT JOIN hr_location lc ON msp.abbreviation = 'LM' AND msp.position = lc.id
        LEFT JOIN prj_organisation og ON msp.abbreviation = 'OM' AND msp.position = og.id
        LEFT JOIN master_menu mm ON msp.abbreviation = 'OM' AND msp.menu_id = mm.id
        WHERE msp.status = '1'
        ORDER BY msp.abbreviation ASC, msp.id DESC
    ";
    $posRes = mysqli_query($con, $posSql);
    if ($posRes) {
        while ($row = mysqli_fetch_assoc($posRes)) {
            $empId = (int)$row['head_name'];
            $abbr = strtoupper(trim((string)$row['abbreviation']));
            if ($empId <= 0 || $abbr == '') {
                continue;
            }

            $posFullName = isset($positions[$abbr]) ? $positions[$abbr] : $abbr;
            $scopeLabel = '';
            $extraDetails = '-';

            if ($abbr == 'BH') {
                $scopeLabel = !empty($row['unit_name']) ? ('Business Unit: ' . $row['unit_name']) : ('Business Unit #' . $row['position']);
            } elseif ($abbr == 'ZH') {
                $scopeLabel = !empty($row['zone_name']) ? ('Zone: ' . $row['zone_name']) : ('Zone #' . $row['position']);
            } elseif ($abbr == 'DH' || $abbr == 'VH') {
                $scopeLabel = !empty($row['dept_name']) ? ('Department: ' . $row['dept_name']) : ('Department #' . $row['position']);
            } elseif ($abbr == 'PM' || $abbr == 'PI') {
                $pName = !empty($row['pname']) ? $row['pname'] : ('Project #' . $row['position']);
                $spName = !empty($row['spname']) ? $row['spname'] : '';
                if ($spName != '') {
                    $scopeLabel = 'Project: ' . $pName . ' / Sub-Project: ' . $spName;
                    $extraDetails = 'Sub-Project: ' . $spName;
                } else {
                    $scopeLabel = 'Project: ' . $pName;
                }
            } elseif ($abbr == 'SM') {
                $scopeLabel = !empty($row['segment_name']) ? ('Segment: ' . $row['segment_name']) : ('Segment #' . $row['position']);
            } elseif ($abbr == 'FM') {
                $scopeLabel = !empty($row['factory_name']) ? ('Factory: ' . $row['factory_name']) : ('Factory #' . $row['position']);
            } elseif ($abbr == 'LM') {
                $scopeLabel = !empty($row['lname']) ? ('Location: ' . $row['lname']) : ('Location #' . $row['position']);
            } elseif ($abbr == 'OM') {
                $orgName = !empty($row['organisation']) ? $row['organisation'] : ('Organisation #' . $row['position']);
                $omMenuName = !empty($row['om_menu_name']) ? $row['om_menu_name'] : 'All Menus';
                $scopeLabel = 'Organisation: ' . $orgName . ' (Menu: ' . $omMenuName . ')';
                $extraDetails = 'Menu: ' . $omMenuName;
            } else {
                $scopeLabel = $posFullName . ' #' . $row['position'];
            }

            if (!isset($empPositions[$empId])) {
                $empPositions[$empId] = array();
            }
            if (!isset($empPositions[$empId][$abbr])) {
                $empPositions[$empId][$abbr] = array();
            }
            $empPositions[$empId][$abbr][] = array(
                'position_id' => (string)$row['position'],
                'sub_prj'     => (string)$row['sub_prj'],
                'menu_id'     => (int)$row['menu_id'],
                'scope_label' => $scopeLabel,
            );

            $empHeldRows[$empId][] = array(
                'source'        => 'set_position',
                'record_id'     => (int)$row['id'],
                'abbr'          => $abbr,
                'position_name' => $posFullName,
                'scope_label'   => $scopeLabel,
                'extra_details' => $extraDetails,
                'assigned_by'   => !empty($row['created_by_name']) ? $row['created_by_name'] : 'N/A',
                'assigned_on'   => !empty($row['created_on']) ? $row['created_on'] : 'N/A',
                'view_url'      => '../setposition_parallel/set_position_view.php?id=' . (int)$row['id'],
            );
        }
    }

    // 2. Load Reporting Authority (RA) grouped by auth_emp_id and department
    $raSql = "
        SELECT
            ra.auth_emp_id,
            ra.auth_dept,
            dp.dept_name,
            COUNT(DISTINCT ra.emp_id) AS emp_cnt,
            GROUP_CONCAT(DISTINCT sub_emp.fullname ORDER BY sub_emp.fullname ASC SEPARATOR ', ') AS sub_emp_names,
            MAX(ra.created_on) AS created_on,
            MAX(cby.fullname) AS created_by_name
        FROM module_set_reporting_auth ra
        LEFT JOIN hr_department dp ON ra.auth_dept = dp.id
        LEFT JOIN mstr_emp sub_emp ON ra.emp_id = sub_emp.id
        LEFT JOIN mstr_emp cby ON ra.created_by = cby.id
        WHERE ra.abbreviation = 'RA' AND ra.status = '1' AND ra.auth_emp_id > 0
        GROUP BY ra.auth_emp_id, ra.auth_dept, dp.dept_name
        ORDER BY dp.dept_name ASC
    ";
    $raRes = mysqli_query($con, $raSql);
    if ($raRes) {
        while ($row = mysqli_fetch_assoc($raRes)) {
            $empId = (int)$row['auth_emp_id'];
            if ($empId <= 0) {
                continue;
            }
            $deptName = !empty($row['dept_name']) ? $row['dept_name'] : ('Dept #' . $row['auth_dept']);
            $cnt = (int)$row['emp_cnt'];
            $empWord = ($cnt === 1) ? 'Emp' : 'Emps';
            $scopeLabel = 'Department: ' . $deptName . ' (' . $cnt . ' ' . $empWord . ')';
            $subNames = !empty($row['sub_emp_names']) ? $row['sub_emp_names'] : ($cnt . ' Employee(s)');

            if (!isset($empPositions[$empId])) {
                $empPositions[$empId] = array();
            }
            if (!isset($empPositions[$empId]['RA'])) {
                $empPositions[$empId]['RA'] = array();
            }
            $empPositions[$empId]['RA'][] = array(
                'position_id' => (string)$row['auth_dept'],
                'sub_prj'     => '',
                'menu_id'     => 0,
                'scope_label' => $scopeLabel,
            );

            $empHeldRows[$empId][] = array(
                'source'        => 'reporting_auth',
                'record_id'     => (int)$row['auth_dept'],
                'abbr'          => 'RA',
                'position_name' => isset($positions['RA']) ? $positions['RA'] : 'Reporting Authority',
                'scope_label'   => $scopeLabel,
                'extra_details' => 'Reporting For: ' . $subNames,
                'assigned_by'   => !empty($row['created_by_name']) ? $row['created_by_name'] : 'N/A',
                'assigned_on'   => !empty($row['created_on']) ? $row['created_on'] : 'N/A',
                'view_url'      => '../setposition_parallel/set_authority_view.php?auth_dept=' . (int)$row['auth_dept'],
            );
        }
    }

    // 3. Load approval matrices & menus
    $matrices = array();
    $matSql = "
        SELECT
            mam.id,
            mam.main_menu_id,
            mam.parent_menu_id,
            mam.menu_id,
            mam.financial_status,
            mam.cash_range_req,
            mam.created_on,
            mam.status AS matrix_status,
            m_main.menu_nme AS module_name,
            m_sub.menu_nme AS sub_module_name,
            m_menu.menu_nme AS menu_name,
            m_menu.menu_link AS menu_link
        FROM module_approval_matrix mam
        LEFT JOIN master_menu m_main ON m_main.id = mam.main_menu_id
        LEFT JOIN master_menu m_sub ON m_sub.id = mam.parent_menu_id
        LEFT JOIN master_menu m_menu ON m_menu.id = mam.menu_id
        WHERE COALESCE(mam.status, '1') != '0'
        ORDER BY m_main.menu_nme ASC, m_menu.menu_nme ASC, mam.id ASC
    ";
    $matRes = mysqli_query($con, $matSql);
    if ($matRes) {
        while ($row = mysqli_fetch_assoc($matRes)) {
            $matrices[(int)$row['id']] = $row;
        }
    }

    // 4. Load stage details
    $stagesByMatrix = array();
    $stgSql = "
        SELECT
            id,
            parent_id,
            stage_no,
            stage,
            emp_type,
            remarks,
            tat,
            min_amt,
            max_amt,
            is_fixed,
            is_parallel
        FROM module_approval_matrix_details
        WHERE status = '1'
        ORDER BY parent_id ASC, CAST(min_amt AS DECIMAL(18,2)) ASC, stage_no ASC, id ASC
    ";
    $stgRes = mysqli_query($con, $stgSql);
    if ($stgRes) {
        while ($row = mysqli_fetch_assoc($stgRes)) {
            $pId = (int)$row['parent_id'];
            if (!isset($stagesByMatrix[$pId])) {
                $stagesByMatrix[$pId] = array();
            }
            $stagesByMatrix[$pId][] = $row;
        }
    }

    // 5. Load direct individual employee details (Non-Parallel & Parallel)
    $stageEmployees = array();
    $empDtlRes = mysqli_query($con, "SELECT parent_id, emp_id FROM module_approval_employee_details WHERE status = '1' AND emp_id > 0");
    if ($empDtlRes) {
        while ($row = mysqli_fetch_assoc($empDtlRes)) {
            $stageId = (int)$row['parent_id'];
            $eId = (int)$row['emp_id'];
            if (!isset($stageEmployees[$stageId])) {
                $stageEmployees[$stageId] = array();
            }
            $stageEmployees[$stageId][$eId] = true;
        }
    }

    // 6. Load Joint Parallel (JP) details
    $stageJp = array();
    $jpRes = mysqli_query($con, "SELECT parent_id, abbr_type, emp_id FROM module_approval_matrix_jp_details WHERE status = '1' ORDER BY id ASC");
    if ($jpRes) {
        while ($row = mysqli_fetch_assoc($jpRes)) {
            $stageId = (int)$row['parent_id'];
            if (!isset($stageJp[$stageId])) {
                $stageJp[$stageId] = array();
            }
            $stageJp[$stageId][] = array(
                'abbr_type' => strtoupper(trim((string)$row['abbr_type'])),
                'emp_id'    => (int)$row['emp_id'],
            );
        }
    }

    // 7. Load Sequence Parallel (SP) details
    $stageSp = array();
    $spRes = mysqli_query($con, "SELECT parent_id, group_id, abbr_type, emp_id FROM module_approval_matrix_sp_details WHERE status = '1' ORDER BY CAST(group_id AS UNSIGNED) ASC, id ASC");
    if ($spRes) {
        while ($row = mysqli_fetch_assoc($spRes)) {
            $stageId = (int)$row['parent_id'];
            if (!isset($stageSp[$stageId])) {
                $stageSp[$stageId] = array();
            }
            $stageSp[$stageId][] = array(
                'group_id'  => (string)$row['group_id'],
                'abbr_type' => strtoupper(trim((string)$row['abbr_type'])),
                'emp_id'    => (int)$row['emp_id'],
            );
        }
    }

    return array(
        'positions'        => $positions,
        'approval_types'   => ewar_getApprovalTypeCatalog(),
        'emp_positions'    => $empPositions,
        'emp_held_rows'    => $empHeldRows,
        'matrices'         => $matrices,
        'stages_by_matrix' => $stagesByMatrix,
        'stage_employees'  => $stageEmployees,
        'stage_jp'         => $stageJp,
        'stage_sp'         => $stageSp,
    );
}

/**
 * Resolve scope strings if an employee holds a given role abbreviation on a given matrix menu.
 */
function ewar_matchEmployeePositionForMenu($empId, $abbr, $menuId, $context)
{
    $abbr = strtoupper(trim((string)$abbr));
    if (!isset($context['emp_positions'][$empId][$abbr])) {
        return array();
    }

    $scopes = array();
    foreach ($context['emp_positions'][$empId][$abbr] as $assign) {
        if ($abbr == 'OM') {
            $omMenuId = (int)$assign['menu_id'];
            if ($omMenuId > 0 && $omMenuId !== (int)$menuId) {
                continue;
            }
        }
        $scopes[] = $assign['scope_label'];
    }
    return array_values(array_unique($scopes));
}

/**
 * Compute all approval menu & stage assignments for a single employee.
 */
function ewar_computeEmployeeApprovals($empId, $context)
{
    $empId = (int)$empId;
    $positions = $context['positions'];
    $approvalTypes = $context['approval_types'];

    $assignments = array();
    $distinctMenus = array();
    $distinctStages = array();

    $posMenus = array();
    foreach (array_keys($positions) as $abbr) {
        $posMenus[$abbr] = array();
    }

    $typeMenus = array();
    foreach (array_keys($approvalTypes) as $tCode) {
        $typeMenus[$tCode] = array();
    }

    foreach ($context['matrices'] as $matrixId => $matrix) {
        $menuId = (int)$matrix['menu_id'];
        $menuKey = ($menuId > 0) ? $menuId : ('matrix_' . $matrixId);
        $stages = isset($context['stages_by_matrix'][$matrixId]) ? $context['stages_by_matrix'][$matrixId] : array();

        $cashRangeEnabled = ((string)$matrix['financial_status'] === '1' && (string)$matrix['cash_range_req'] === '1');

        foreach ($stages as $stage) {
            $stageId = (int)$stage['id'];
            $isParallel = (int)$stage['is_parallel'];
            $empType = strtoupper(trim((string)$stage['emp_type']));
            $cashRangeLabel = $cashRangeEnabled ? ($stage['min_amt'] . ' - ' . $stage['max_amt']) : 'Non-Cash / All';

            $matchedEntries = array();

            if ($isParallel === 0 && $empType == 'IN') {
                if (!empty($context['stage_employees'][$stageId][$empId])) {
                    $matchedEntries[] = array(
                        'approval_type_code'  => 'IND_NP',
                        'approval_type_label' => $approvalTypes['IND_NP'],
                        'role_abbr'           => 'IN',
                        'role_name'           => isset($positions['IN']) ? $positions['IN'] : 'Individual',
                        'group_id'            => '',
                        'scope_details'       => 'Direct Employee (Individual Non-Parallel)',
                    );
                }
            } elseif ($isParallel === 1) {
                if ($empType == 'IN') {
                    if (!empty($context['stage_employees'][$stageId][$empId])) {
                        $matchedEntries[] = array(
                            'approval_type_code'  => 'PARALLEL',
                            'approval_type_label' => $approvalTypes['PARALLEL'],
                            'role_abbr'           => 'IN',
                            'role_name'           => isset($positions['IN']) ? $positions['IN'] : 'Individual',
                            'group_id'            => '',
                            'scope_details'       => 'Direct Employee (Parallel)',
                        );
                    }
                } elseif ($empType != '' && $empType != 'JP' && $empType != 'SP') {
                    $scopes = ewar_matchEmployeePositionForMenu($empId, $empType, $menuId, $context);
                    if (!empty($scopes)) {
                        $matchedEntries[] = array(
                            'approval_type_code'  => 'PARALLEL',
                            'approval_type_label' => $approvalTypes['PARALLEL'],
                            'role_abbr'           => $empType,
                            'role_name'           => isset($positions[$empType]) ? $positions[$empType] : $empType,
                            'group_id'            => '',
                            'scope_details'       => implode('; ', $scopes),
                        );
                    }
                }
            } elseif ($isParallel === 0 && $empType != '' && $empType != 'JP' && $empType != 'SP' && $empType != 'CP') {
                $scopes = ewar_matchEmployeePositionForMenu($empId, $empType, $menuId, $context);
                if (!empty($scopes)) {
                    $matchedEntries[] = array(
                        'approval_type_code'  => 'POS_NP',
                        'approval_type_label' => $approvalTypes['POS_NP'],
                        'role_abbr'           => $empType,
                        'role_name'           => isset($positions[$empType]) ? $positions[$empType] : $empType,
                        'group_id'            => '',
                        'scope_details'       => implode('; ', $scopes),
                    );
                }
            } elseif ($isParallel === 2 || $empType == 'JP' || $isParallel === 4 || $empType == 'CP') {
                $isCp = ($isParallel === 4 || $empType == 'CP');
                $typeCode = $isCp ? 'CP' : 'JP';
                $typeText = $isCp ? 'Common Parallel' : 'Joint Parallel';
                $jpRows = isset($context['stage_jp'][$stageId]) ? $context['stage_jp'][$stageId] : array();
                $matchedRoles = array();
                foreach ($jpRows as $jp) {
                    $abbr = $jp['abbr_type'];
                    if ($abbr == 'IN') {
                        if ((int)$jp['emp_id'] === $empId) {
                            if (!isset($matchedRoles['IN'])) {
                                $matchedRoles['IN'] = array();
                            }
                            $matchedRoles['IN'][] = 'Direct Employee (' . $typeText . ')';
                        }
                    } elseif ($abbr != '') {
                        $scopes = ewar_matchEmployeePositionForMenu($empId, $abbr, $menuId, $context);
                        if (!empty($scopes)) {
                            if (!isset($matchedRoles[$abbr])) {
                                $matchedRoles[$abbr] = array();
                            }
                            $matchedRoles[$abbr] = array_merge($matchedRoles[$abbr], $scopes);
                        }
                    }
                }
                foreach ($matchedRoles as $abbr => $scopes) {
                    $matchedEntries[] = array(
                        'approval_type_code'  => $typeCode,
                        'approval_type_label' => $approvalTypes[$typeCode],
                        'role_abbr'           => $abbr,
                        'role_name'           => isset($positions[$abbr]) ? $positions[$abbr] : $abbr,
                        'group_id'            => '',
                        'scope_details'       => implode('; ', array_unique($scopes)),
                    );
                }
            } elseif ($isParallel === 3 || $empType == 'SP') {
                $spRows = isset($context['stage_sp'][$stageId]) ? $context['stage_sp'][$stageId] : array();
                $matchedByGroupRole = array();
                foreach ($spRows as $sp) {
                    $abbr = $sp['abbr_type'];
                    $grp = ($sp['group_id'] != '') ? $sp['group_id'] : '1';
                    $key = $grp . '|' . $abbr;
                    if ($abbr == 'IN') {
                        if ((int)$sp['emp_id'] === $empId) {
                            if (!isset($matchedByGroupRole[$key])) {
                                $matchedByGroupRole[$key] = array('group_id' => $grp, 'abbr' => 'IN', 'scopes' => array());
                            }
                            $matchedByGroupRole[$key]['scopes'][] = 'Direct Employee (Sequence Parallel Group ' . $grp . ')';
                        }
                    } elseif ($abbr != '') {
                        $scopes = ewar_matchEmployeePositionForMenu($empId, $abbr, $menuId, $context);
                        if (!empty($scopes)) {
                            if (!isset($matchedByGroupRole[$key])) {
                                $matchedByGroupRole[$key] = array('group_id' => $grp, 'abbr' => $abbr, 'scopes' => array());
                            }
                            $matchedByGroupRole[$key]['scopes'] = array_merge($matchedByGroupRole[$key]['scopes'], $scopes);
                        }
                    }
                }
                foreach ($matchedByGroupRole as $item) {
                    $abbr = $item['abbr'];
                    $matchedEntries[] = array(
                        'approval_type_code'  => 'SP',
                        'approval_type_label' => $approvalTypes['SP'],
                        'role_abbr'           => $abbr,
                        'role_name'           => isset($positions[$abbr]) ? $positions[$abbr] : $abbr,
                        'group_id'            => $item['group_id'],
                        'scope_details'       => implode('; ', array_unique($item['scopes'])),
                    );
                }
            }

            foreach ($matchedEntries as $entry) {
                $distinctMenus[$menuKey] = true;
                $distinctStages[$stageId] = true;
                $rAbbr = $entry['role_abbr'];
                if (!isset($posMenus[$rAbbr])) {
                    $posMenus[$rAbbr] = array();
                }
                $posMenus[$rAbbr][$menuKey] = true;
                $typeMenus[$entry['approval_type_code']][$menuKey] = true;

                $assignments[] = array(
                    'matrix_id'           => $matrixId,
                    'main_menu_id'        => (int)$matrix['main_menu_id'],
                    'module_name'         => !empty($matrix['module_name']) ? $matrix['module_name'] : 'N/A',
                    'sub_module_name'     => !empty($matrix['sub_module_name']) ? $matrix['sub_module_name'] : 'N/A',
                    'menu_id'             => $menuId,
                    'menu_name'           => !empty($matrix['menu_name']) ? $matrix['menu_name'] : ('Menu #' . $menuId),
                    'menu_link'           => !empty($matrix['menu_link']) ? $matrix['menu_link'] : '',
                    'cash_range'          => $cashRangeLabel,
                    'stage_detail_id'     => $stageId,
                    'stage_no'            => (int)$stage['stage_no'],
                    'stage_no_label'      => ewar_formatStageNumber($stage['stage_no']),
                    'stage_name'          => !empty($stage['stage']) ? $stage['stage'] : 'N/A',
                    'approval_type_code'  => $entry['approval_type_code'],
                    'approval_type_label' => $entry['approval_type_label'],
                    'role_abbr'           => $rAbbr,
                    'role_name'           => $entry['role_name'],
                    'group_id'            => $entry['group_id'],
                    'scope_details'       => $entry['scope_details'],
                    'tat'                 => ($stage['tat'] != '') ? $stage['tat'] : '-',
                    'remarks'             => ($stage['remarks'] != '') ? $stage['remarks'] : '-',
                );
            }
        }
    }

    $posMenuCounts = array();
    foreach ($posMenus as $abbr => $menuSet) {
        $posMenuCounts[$abbr] = count($menuSet);
    }

    $typeMenuCounts = array();
    foreach ($typeMenus as $tCode => $menuSet) {
        $typeMenuCounts[$tCode] = count($menuSet);
    }

    $heldRows = isset($context['emp_held_rows'][$empId]) ? $context['emp_held_rows'][$empId] : array();

    return array(
        'total_menus'        => count($distinctMenus),
        'total_stages'       => count($distinctStages),
        'pos_menu_counts'    => $posMenuCounts,
        'type_menu_counts'   => $typeMenuCounts,
        'assignments'        => $assignments,
        'held_position_rows' => $heldRows,
    );
}

/**
 * Simple integer comparison helper.
 */
function ewar_compareInt($x, $y)
{
    if ($x == $y) {
        return 0;
    }
    return ($x < $y) ? -1 : 1;
}

$GLOBALS['ewar_sort_col'] = 'total_menus';
$GLOBALS['ewar_sort_dir'] = 'DESC';

function ewar_sortEmployeeRowsCallback($a, $b)
{
    $sortCol = $GLOBALS['ewar_sort_col'];
    $sortDir = $GLOBALS['ewar_sort_dir'];

    $cmp = 0;
    if ($sortCol == 'fullname') {
        $cmp = strcasecmp($a['fullname'], $b['fullname']);
    } elseif ($sortCol == 'dept_name') {
        $cmp = strcasecmp($a['dept_name'], $b['dept_name']);
    } elseif ($sortCol == 'total_stages') {
        $cmp = ewar_compareInt($a['total_stages'], $b['total_stages']);
    } elseif (strpos($sortCol, 'pos_') === 0) {
        $abbr = substr($sortCol, 4);
        $aVal = isset($a['pos_menu_counts'][$abbr]) ? (int)$a['pos_menu_counts'][$abbr] : 0;
        $bVal = isset($b['pos_menu_counts'][$abbr]) ? (int)$b['pos_menu_counts'][$abbr] : 0;
        $cmp = ewar_compareInt($aVal, $bVal);
    } else {
        $cmp = ewar_compareInt($a['total_menus'], $b['total_menus']);
    }

    if ($cmp === 0) {
        $tie = ewar_compareInt($b['total_menus'], $a['total_menus']);
        if ($tie !== 0) {
            return $tie;
        }
        return strcasecmp($a['fullname'], $b['fullname']);
    }

    return ($sortDir == 'ASC') ? $cmp : -$cmp;
}

/**
 * Fetch employees from mstr_emp and compute filtered/sorted report rows.
 */
function ewar_getEmployeeReportRows($con, $filters = array(), $context = null)
{
    if ($context === null) {
        $context = ewar_loadApprovalContext($con);
    }

    $where = array("1=1");

    $empIdFilter = isset($filters['emp_id']) ? (int)$filters['emp_id'] : 0;
    if ($empIdFilter > 0) {
        $where[] = "e.id = " . $empIdFilter;
    }

    $empStatus = isset($filters['emp_status']) ? trim((string)$filters['emp_status']) : '1';
    if ($empStatus != '' && $empStatus != 'all') {
        $where[] = "e.status = '" . mysqli_real_escape_string($con, $empStatus) . "'";
    }

    $deptFilter = isset($filters['dept_id']) ? (int)$filters['dept_id'] : 0;
    if ($deptFilter > 0) {
        $where[] = "sr.department_id = " . $deptFilter;
    }

    $whereSql = implode(' AND ', $where);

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
            MAX(d.dept_name) AS dept_name,
            MAX(l.lname) AS location_name
        FROM mstr_emp e
        LEFT JOIN hr_employee_service_register sr
            ON ((sr.ref_id = 0 AND sr.emp_name = e.id) OR (sr.ref_id <> 0 AND e.mstr_ref_id = sr.ref_id))
        LEFT JOIN hr_department d ON sr.department_id = d.id
        LEFT JOIN hr_location l ON sr.location_id = l.id
        WHERE $whereSql
        GROUP BY e.id, e.fullname, e.designation, e.contact, e.uemail, e.status
        ORDER BY e.fullname ASC
    ";

    $empRes = mysqli_query($con, $empSql);
    $rows = array();

    $posFilter = isset($filters['position_type']) ? strtoupper(trim((string)$filters['position_type'])) : '';
    $typeFilter = isset($filters['approval_type']) ? strtoupper(trim((string)$filters['approval_type'])) : '';
    $menuFilter = isset($filters['menu_id']) ? (int)$filters['menu_id'] : 0;
    $search = isset($filters['search']) ? strtolower(trim((string)$filters['search'])) : '';

    if ($empRes) {
        while ($emp = mysqli_fetch_assoc($empRes)) {
            $empId = (int)$emp['id'];
            $summary = ewar_computeEmployeeApprovals($empId, $context);

            if ($posFilter != '') {
                $posCnt = isset($summary['pos_menu_counts'][$posFilter]) ? (int)$summary['pos_menu_counts'][$posFilter] : 0;
                if ($posCnt === 0) {
                    continue;
                }
            }

            if ($typeFilter != '') {
                $typeCnt = isset($summary['type_menu_counts'][$typeFilter]) ? (int)$summary['type_menu_counts'][$typeFilter] : 0;
                if ($typeCnt === 0) {
                    continue;
                }
            }

            if ($menuFilter > 0) {
                $hasMenu = false;
                foreach ($summary['assignments'] as $asgn) {
                    if ((int)$asgn['menu_id'] === $menuFilter) {
                        $hasMenu = true;
                        break;
                    }
                }
                if (!$hasMenu) {
                    continue;
                }
            }

            if ($search != '') {
                $empNameStr = isset($emp['fullname']) ? $emp['fullname'] : '';
                $empCodeStr = isset($emp['employee_code']) ? $emp['employee_code'] : '';
                $empDesigStr = isset($emp['designation']) ? $emp['designation'] : '';
                $hrPosStr = isset($emp['hr_position']) ? $emp['hr_position'] : '';
                $deptStr = isset($emp['dept_name']) ? $emp['dept_name'] : '';
                $locStr = isset($emp['location_name']) ? $emp['location_name'] : '';

                $haystack = strtolower($empNameStr . ' ' . $empCodeStr . ' ' . $empDesigStr . ' ' . $hrPosStr . ' ' . $deptStr . ' ' . $locStr);
                $matchedText = (strpos($haystack, $search) !== false);

                if (!$matchedText) {
                    foreach ($summary['assignments'] as $asgn) {
                        $mText = strtolower($asgn['menu_name'] . ' ' . $asgn['module_name'] . ' ' . $asgn['role_abbr'] . ' ' . $asgn['approval_type_label']);
                        if (strpos($mText, $search) !== false) {
                            $matchedText = true;
                            break;
                        }
                    }
                }
                if (!$matchedText) {
                    continue;
                }
            }

            $desigDisplay = '';
            if (!empty($emp['hr_position'])) {
                $desigDisplay = trim((string)$emp['hr_position']);
            } elseif (!empty($emp['designation'])) {
                $desigDisplay = trim((string)$emp['designation']);
            }

            $rows[] = array(
                'id'               => $empId,
                'fullname'         => trim((string)$emp['fullname']),
                'employee_code'    => isset($emp['employee_code']) ? trim((string)$emp['employee_code']) : '',
                'designation'      => $desigDisplay,
                'dept_name'        => isset($emp['dept_name']) ? trim((string)$emp['dept_name']) : '',
                'location_name'    => isset($emp['location_name']) ? trim((string)$emp['location_name']) : '',
                'status'           => (string)$emp['status'],
                'total_menus'      => $summary['total_menus'],
                'total_stages'     => $summary['total_stages'],
                'pos_menu_counts'  => $summary['pos_menu_counts'],
                'type_menu_counts' => $summary['type_menu_counts'],
            );
        }
    }

    $GLOBALS['ewar_sort_col'] = isset($filters['sort_col']) ? trim((string)$filters['sort_col']) : 'total_menus';
    $sortDirVal = isset($filters['sort_dir']) ? strtoupper(trim((string)$filters['sort_dir'])) : 'DESC';
    $GLOBALS['ewar_sort_dir'] = ($sortDirVal == 'ASC') ? 'ASC' : 'DESC';

    usort($rows, 'ewar_sortEmployeeRowsCallback');

    return $rows;
}

/**
 * Filter a single employee's assigned positions/authorities for the View page.
 */
function ewar_filterEmployeeHeldPositions($heldRows, $filters = array())
{
    $posFilter = isset($filters['pos_filter']) ? strtoupper(trim((string)$filters['pos_filter'])) : '';
    $search = isset($filters['pos_search']) ? strtolower(trim((string)$filters['pos_search'])) : '';

    $filtered = array();
    foreach ($heldRows as $row) {
        if ($posFilter != '' && strtoupper($row['abbr']) != $posFilter) {
            continue;
        }
        if ($search != '') {
            $haystack = strtolower(
                $row['abbr'] . ' ' .
                $row['position_name'] . ' ' .
                $row['scope_label'] . ' ' .
                $row['extra_details'] . ' ' .
                $row['assigned_by']
            );
            if (strpos($haystack, $search) === false) {
                continue;
            }
        }
        $filtered[] = $row;
    }
    return $filtered;
}

/**
 * Filter a single employee's detailed assignments for the View / View Excel / View PDF pages.
 */
function ewar_filterEmployeeAssignments($assignments, $filters = array())
{
    $modFilter = isset($filters['main_menu_id']) ? (int)$filters['main_menu_id'] : 0;
    $typeFilter = isset($filters['approval_type']) ? strtoupper(trim((string)$filters['approval_type'])) : '';
    $posFilter = isset($filters['position_type']) ? strtoupper(trim((string)$filters['position_type'])) : '';
    $search = isset($filters['search']) ? strtolower(trim((string)$filters['search'])) : '';

    $filtered = array();
    foreach ($assignments as $row) {
        if ($modFilter > 0 && (int)$row['main_menu_id'] !== $modFilter) {
            continue;
        }
        if ($typeFilter != '' && strtoupper($row['approval_type_code']) != $typeFilter) {
            continue;
        }
        if ($posFilter != '' && strtoupper($row['role_abbr']) != $posFilter) {
            continue;
        }
        if ($search != '') {
            $haystack = strtolower(
                $row['module_name'] . ' ' .
                $row['sub_module_name'] . ' ' .
                $row['menu_name'] . ' ' .
                $row['stage_name'] . ' ' .
                $row['stage_no_label'] . ' ' .
                $row['approval_type_label'] . ' ' .
                $row['role_abbr'] . ' ' .
                $row['role_name'] . ' ' .
                $row['scope_details']
            );
            if (strpos($haystack, $search) === false) {
                continue;
            }
        }
        $filtered[] = $row;
    }
    return $filtered;
}

/**
 * Fetch single employee header info from mstr_emp + hr_employee_service_register.
 */
function ewar_getEmployeeDetails($con, $empId)
{
    $empId = (int)$empId;
    $sql = "
        SELECT
            e.id,
            e.fullname,
            e.designation,
            e.contact,
            e.uemail,
            e.status,
            MAX(sr.employee_id) AS employee_code,
            MAX(sr.position) AS hr_position,
            MAX(d.dept_name) AS dept_name,
            MAX(l.lname) AS location_name
        FROM mstr_emp e
        LEFT JOIN hr_employee_service_register sr
            ON ((sr.ref_id = 0 AND sr.emp_name = e.id) OR (sr.ref_id <> 0 AND e.mstr_ref_id = sr.ref_id))
        LEFT JOIN hr_department d ON sr.department_id = d.id
        LEFT JOIN hr_location l ON sr.location_id = l.id
        WHERE e.id = $empId
        GROUP BY e.id, e.fullname, e.designation, e.contact, e.uemail, e.status
    ";
    $res = mysqli_query($con, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        return mysqli_fetch_assoc($res);
    }
    return null;
}

/**
 * Render standard ERP pagination HTML matching other listing pages.
 */
function ewar_buildPaginationHtml($totalData, $limit, $page, $start, $jsFunc = 'navPage')
{
    $showingStart = ($totalData > 0) ? ($start + 1) : 0;
    $showingEnd = min($start + $limit, $totalData);
    $string = "Showing " . $showingStart . " to " . $showingEnd . " of " . $totalData . " entries";

    $html = '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination">';

    $totalLinks = ($limit > 0) ? (int)ceil($totalData / $limit) : 1;
    if ($totalLinks < 1) {
        $totalLinks = 1;
    }

    $pageArray = array();
    if ($totalLinks > 4) {
        if ($page < 5) {
            for ($count = 1; $count <= 5; $count++) {
                $pageArray[] = $count;
            }
            $pageArray[] = '...';
            $pageArray[] = $totalLinks;
        } else {
            $endLimit = $totalLinks - 5;
            if ($page > $endLimit) {
                $pageArray[] = 1;
                $pageArray[] = '...';
                for ($count = $endLimit; $count <= $totalLinks; $count++) {
                    $pageArray[] = $count;
                }
            } else {
                $pageArray[] = 1;
                $pageArray[] = '...';
                for ($count = $page - 1; $count <= $page + 1; $count++) {
                    $pageArray[] = $count;
                }
                $pageArray[] = '...';
                $pageArray[] = $totalLinks;
            }
        }
    } else {
        for ($count = 1; $count <= $totalLinks; $count++) {
            $pageArray[] = $count;
        }
    }

    $previousLink = '';
    $nextLink = '';
    $pageLink = '';

    for ($count = 0; $count < count($pageArray); $count++) {
        if ($page == $pageArray[$count]) {
            $pageLink .= '<li class="page-item active"><a class="page-link" href="javascript:void(0)" data-page="' . $pageArray[$count] . '">' . $pageArray[$count] . ' <span class="sr-only">(current)</span></a></li>';

            $previousId = $pageArray[$count] - 1;
            if ($previousId > 0) {
                $previousLink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previousId . '" onClick="' . $jsFunc . '(' . $previousId . ')">Previous</a></li>';
            } else {
                $previousLink = '<li class="page-item disabled"><a class="page-link" href="javascript:void(0)">Previous</a></li>';
            }

            $nextId = $pageArray[$count] + 1;
            if ($nextId > $totalLinks) {
                $nextLink = '<li class="page-item disabled"><a class="page-link" href="javascript:void(0)">Next</a></li>';
            } else {
                $nextLink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $nextId . '" onClick="' . $jsFunc . '(' . $nextId . ')">Next</a></li>';
            }
        } else {
            if ($pageArray[$count] === '...') {
                $pageLink .= '<li class="page-item disabled"><a class="page-link" href="javascript:void(0)">...</a></li>';
            } else {
                $pageLink .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $pageArray[$count] . '" onClick="' . $jsFunc . '(' . $pageArray[$count] . ')">' . $pageArray[$count] . '</a></li>';
            }
        }
    }

    $html .= $previousLink . $pageLink . $nextLink;
    $html .= '</ul></nav></div></div>';

    return $html;
}
