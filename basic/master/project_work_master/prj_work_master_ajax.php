<?php
require_once('../../auth.php');
require_once('../../config.php');

header('Content-Type: application/json; charset=utf-8');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function jsonResponse($success, $message, $extra = [])
{
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $extra));
    exit;
}

function validateVirtualMaterial($con, $materialId)
{
    $sql = "
        SELECT pm.id, pm.material_name
    FROM prj_material pm
    INNER JOIN prj_category c
        ON pm.category_id = c.id
    WHERE UPPER(TRIM(c.name)) = 'VIRTUAL'
      AND UPPER(TRIM(c.code)) = 'V'
      AND pm.id = ?
      AND pm.material_name IS NOT NULL
      AND TRIM(pm.material_name) <> ''
    LIMIT 1
    ";


    $stmt = $con->prepare($sql);
    $stmt->bind_param('i', $materialId);
    $stmt->execute();
    $stmt->store_result();

    $valid = ($stmt->num_rows === 1);

    $stmt->close();

    return $valid;
}

function insertWorkHistory(
    $con,
    $workMasterId,
    $action,
    $stage,
    $status,
    $remark,
    $actionBy
) {
    $sql = "
        INSERT INTO project_work_master_history
            (
                work_master_id,
                `action`,
                stage,
                status,
                remark,
                action_by,
                action_on
            )
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ";

    $stmt = $con->prepare($sql);

    $stmt->bind_param(
        'isiisi',
        $workMasterId,
        $action,
        $stage,
        $status,
        $remark,
        $actionBy
    );

    $stmt->execute();
    $stmt->close();
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        jsonResponse(false, 'Invalid request method.');
    }

    if (
        !isset($_SESSION['ERP_SESS_ID']) ||
        (int)$_SESSION['ERP_SESS_ID'] <= 0
    ) {
        jsonResponse(false, 'Session expired. Please log in again.');
    }

    $sessionid = (int)$_SESSION['ERP_SESS_ID'];
    $action = $_POST['action'] ?? 'save_requests';

    // Load projects belonging to the selected organisation for this employee.
    if ($action === 'load_projects') {
        $orgIdForProjects = filter_var(
            $_POST['org_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if ($orgIdForProjects === false || $orgIdForProjects === null || $orgIdForProjects <= 0) {
            jsonResponse(false, 'Please select a valid organisation.', ['projects' => []]);
        }

        $projectSql = "
            SELECT DISTINCT p.id, p.pname
            FROM hr_employee_service_register x
            INNER JOIN mstr_emp y
                ON (
                    (x.ref_id = 0 AND x.emp_name = y.id)
                    OR
                    (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id)
                )
            INNER JOIN prj_project p ON p.id = x.prj_id
            WHERE y.id = ?
              AND y.status = '1'
              AND x.org_nm = ?
            ORDER BY p.pname
        ";

        $projectStmt = $con->prepare($projectSql);
        $projectStmt->bind_param('ii', $sessionid, $orgIdForProjects);
        $projectStmt->execute();
        $projectResult = $projectStmt->get_result();
        $projects = [];

        while ($projectRow = $projectResult->fetch_assoc()) {
            $projects[] = [
                'id' => (int)$projectRow['id'],
                'pname' => $projectRow['pname']
            ];
        }

        $projectStmt->close();
        jsonResponse(true, 'Projects loaded successfully.', ['projects' => $projects]);
    }

    if ($action === 'load_request') {

        $requestId = filter_var(
            $_POST['request_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if ($requestId === false || $requestId === null || $requestId <= 0) {
            jsonResponse(false, 'Invalid request ID.');
        }

        $parentSql = "
            SELECT
                id,
                unique_id,
                project_id,
                org_id,
                remark,
                status,
                created_by
            FROM prj_work_master
            WHERE id = ?
            LIMIT 1
        ";

        $parentStmt = $con->prepare($parentSql);
        $parentStmt->bind_param('i', $requestId);
        $parentStmt->execute();

        $request = $parentStmt->get_result()->fetch_assoc();

        $parentStmt->close();

        if (!$request) {
            jsonResponse(false, 'Request not found.');
        }

        $childSql = "
            SELECT
                wm_item.material_id,
                pm.material_name,
                wm_item.alias,
                wm_item.hsn_code,
                wm_item.uom
            FROM prj_work_material wm_item
            LEFT JOIN prj_material pm
                ON pm.id = wm_item.material_id
            WHERE wm_item.work_master_id = ?
            ORDER BY wm_item.material_id
        ";

        $childStmt = $con->prepare($childSql);
        $childStmt->bind_param('i', $requestId);
        $childStmt->execute();

        $result = $childStmt->get_result();

        $materials = [];

        while ($row = $result->fetch_assoc()) {
            $materials[] = $row;
        }

        $childStmt->close();

        jsonResponse(true, 'Request loaded successfully.', [
            'request' => $request,
            'materials' => $materials
        ]);
    }

    if ($action !== 'save_requests') {
        jsonResponse(false, 'Invalid action.');
    }

    if (!isset($_POST['save_requests'])) {
        jsonResponse(false, 'Invalid form submission.');
    }

    $org = filter_var(
        $_POST['org'] ?? '',
        FILTER_VALIDATE_INT
    );

    $project = filter_var(
        $_POST['pid'] ?? '',
        FILTER_VALIDATE_INT
    );

    $remark = trim($_POST['remark'] ?? '');

    $editId = filter_var(
        $_POST['edit_id'] ?? 0,
        FILTER_VALIDATE_INT
    );

    if (
        $editId === false ||
        $editId === null ||
        $editId < 0
    ) {
        jsonResponse(false, 'Invalid edit request ID.');
    }

    if (
        $org === false ||
        $org === null ||
        $org <= 0 ||
        $project === false ||
        $project === null ||
        $project <= 0 ||
        $remark === ''
    ) {
        jsonResponse(false, 'Please complete all required fields.');
    }

    $materials = $_POST['mtrl'] ?? [];
    $aliases = $_POST['alias'] ?? [];
    $uoms = $_POST['uom'] ?? [];
    $hsns = $_POST['hsn_code'] ?? [];

    if (
        !is_array($materials) ||
        !is_array($aliases) ||
        !is_array($uoms) ||
        !is_array($hsns)
    ) {
        jsonResponse(false, 'Invalid material details.');
    }

    $rowCount = count($materials);

    if (
        $rowCount < 1 ||
        count($aliases) !== $rowCount ||
        count($uoms) !== $rowCount ||
        count($hsns) !== $rowCount
    ) {
        jsonResponse(
            false,
            'Material, Alias, UOM and HSN rows do not match.'
        );
    }

    $materialRows = [];
    $seenMaterials = [];

    foreach ($materials as $index => $value) {
        $rawMaterial = trim((string)$value);
        $alias = trim((string)($aliases[$index] ?? ''));
        $uom = trim((string)($uoms[$index] ?? ''));
        $hsn = trim((string)($hsns[$index] ?? ''));

        if ($rawMaterial === '' || $uom === '' || $hsn === '') {
            jsonResponse(
                false,
                'Please check Material, UOM and HSN Code in row ' . ($index + 1) . '.'
            );
        }

        if (strpos($rawMaterial, 'new:') === 0) {
            $materialName = trim(substr($rawMaterial, 4));
            if ($materialName === '') {
                jsonResponse(false, 'Please enter a valid material name in row ' . ($index + 1) . '.');
            }
            $duplicateKey = 'name:' . strtolower($materialName);
            $materialRows[] = [
                'material_id' => 0,
                'material_name' => $materialName,
                'alias' => $alias,
                'uom' => $uom,
                'hsn_code' => $hsn
            ];
        } else {
            $materialId = filter_var($rawMaterial, FILTER_VALIDATE_INT);
            if ($materialId === false || $materialId === null || $materialId <= 0) {
                jsonResponse(false, 'Invalid material selection in row ' . ($index + 1) . '.');
            }
            $duplicateKey = 'id:' . (int)$materialId;
            $materialRows[] = [
                'material_id' => (int)$materialId,
                'material_name' => '',
                'alias' => $alias,
                'uom' => $uom,
                'hsn_code' => $hsn
            ];
        }

        if (isset($seenMaterials[$duplicateKey])) {
            jsonResponse(false, 'Duplicate materials are not allowed.');
        }
        $seenMaterials[$duplicateKey] = true;
    }

    foreach ($materialRows as $index => $row) {
        if ($row['material_id'] > 0 && !validateVirtualMaterial($con, $row['material_id'])) {
            jsonResponse(
                false,
                'Invalid Virtual Material in row ' . ($index + 1) . '.'
            );
        }
    }

 // Prevent duplicate Project Name in Work Master.
$duplicateSql = "
    SELECT wm.id
    FROM prj_work_master wm
    INNER JOIN prj_project p
        ON p.id = wm.project_id
    WHERE LOWER(TRIM(p.pname)) = (
        SELECT LOWER(TRIM(p2.pname))
        FROM prj_project p2
        WHERE p2.id = ?
        LIMIT 1
    )
";

if ($editId > 0) {
    $duplicateSql .= " AND wm.id <> ?";
}

$duplicateSql .= " LIMIT 1";

$duplicateStmt = $con->prepare($duplicateSql);

if ($editId > 0) {
    $duplicateStmt->bind_param('ii', $project, $editId);
} else {
    $duplicateStmt->bind_param('i', $project);
}

$duplicateStmt->execute();
$duplicateResult = $duplicateStmt->get_result();

if ($duplicateResult->num_rows > 0) {
    $duplicateStmt->close();
    jsonResponse(false, 'This Project Name already exists in Work Master.');
}

$duplicateStmt->close();

    $con->begin_transaction();

    $categorySql = "
        SELECT id
        FROM prj_category
        WHERE UPPER(TRIM(name)) = 'VIRTUAL'
          AND UPPER(TRIM(code)) = 'V'
        LIMIT 1
    ";
    $categoryResult = $con->query($categorySql);
    $categoryRow = $categoryResult->fetch_assoc();

    if (!$categoryRow) {
        throw new Exception('Virtual material category was not found.');
    }

    $virtualCategoryId = (int)$categoryRow['id'];

    $findMaterialSql = "
        SELECT id
        FROM prj_material
        WHERE LOWER(TRIM(material_name)) = LOWER(TRIM(?))
          AND category_id = ?
        LIMIT 1
    ";
    $findMaterialStmt = $con->prepare($findMaterialSql);

    $insertMaterialSql = "
        INSERT INTO prj_material
        (
            org_id, prj_id, sprj_id, material_name, uom, hsn_code,
            lpp, lpd, lpv, emp_id, dept_id, ra_id, comment, code,
            subcategory_id, category_id, subgroup_id, group_id,
            created_by, created_on, approval_by, status, stage_no, update_status
        )
        VALUES (?, ?, '0', ?, ?, ?, '0', '', '', '0', '0', '0', ?, '',
                '0', ?, '0', '0', ?, NOW(), '0', '0', '0', '0')
    ";
    $insertMaterialStmt = $con->prepare($insertMaterialSql);

    foreach ($materialRows as $rowIndex => &$row) {
        if ($row['material_id'] > 0) {
            continue;
        }

        $newMaterialName = $row['material_name'];
        $findMaterialStmt->bind_param('si', $newMaterialName, $virtualCategoryId);
        $findMaterialStmt->execute();
        $foundMaterial = $findMaterialStmt->get_result()->fetch_assoc();

        if ($foundMaterial) {
            $row['material_id'] = (int)$foundMaterial['id'];
        } else {
            $materialOrg = (string)$org;
            $materialProject = (string)$project;
            $materialNameForInsert = $newMaterialName;
            $materialUom = $row['uom'];
            $materialHsn = $row['hsn_code'];
            $materialRemark = 'Material added from Project Work Master';
            $materialCategory = (string)$virtualCategoryId;
            $materialCreatedBy = (string)$sessionid;

            $insertMaterialStmt->bind_param(
                'ssssssss',
                $materialOrg,
                $materialProject,
                $materialNameForInsert,
                $materialUom,
                $materialHsn,
                $materialRemark,
                $materialCategory,
                $materialCreatedBy
            );
            $insertMaterialStmt->execute();

            $newMaterialId = (int)$con->insert_id;
            if ($newMaterialId <= 0) {
                throw new Exception('Unable to create new Virtual Material: ' . $newMaterialName);
            }

            $materialUniqueId = 'Mtrl-' . $newMaterialId;
            $uniqueStmt = $con->prepare("UPDATE prj_material SET unique_id = ? WHERE id = ?");
            $uniqueStmt->bind_param('si', $materialUniqueId, $newMaterialId);
            $uniqueStmt->execute();
            $uniqueStmt->close();

            $row['material_id'] = $newMaterialId;
        }
    }
    unset($row);

    $findMaterialStmt->close();
    $insertMaterialStmt->close();

    $resolvedIds = [];
    foreach ($materialRows as $index => $row) {
        $resolvedId = (int)$row['material_id'];

        if (isset($resolvedIds[$resolvedId])) {
            throw new Exception('Duplicate materials are not allowed. Row ' . ($index + 1) . '.');
        }
        $resolvedIds[$resolvedId] = true;

        if (!validateVirtualMaterial($con, $resolvedId)) {
            throw new Exception('Invalid Virtual Material in row ' . ($index + 1) . '.');
        }
    }

    if ($editId > 0) {

        $checkSql = "
            SELECT id
            FROM prj_work_master
            WHERE id = ?
            LIMIT 1
            FOR UPDATE
        ";

        $checkStmt = $con->prepare($checkSql);
        $checkStmt->bind_param('i', $editId);
        $checkStmt->execute();

        $existingRequest = $checkStmt->get_result()->fetch_assoc();

        $checkStmt->close();

        if (!$existingRequest) {
            throw new Exception('Request not found.');
        }

        // Save directly as active; no approval stages are used in this process.
        $updatedStatus = 1;
        $updatedStage = 0;

        $updateSql = "
            UPDATE prj_work_master
            SET project_id = ?,
                org_id = ?,
                status = ?,
                stage = ?,
                remark = ?
            WHERE id = ?
        ";

        $updateStmt = $con->prepare($updateSql);

        $updateStmt->bind_param(
            'iiiisi',
            $project,
            $org,
            $updatedStatus,
            $updatedStage,
            $remark,
            $editId
        );

        $updateStmt->execute();
        $updateStmt->close();

        $idSql = "
            SELECT unique_id, stage, status
            FROM prj_work_master
            WHERE id = ?
            LIMIT 1
        ";

        $idStmt = $con->prepare($idSql);
        $idStmt->bind_param('i', $editId);
        $idStmt->execute();

        $savedParent = $idStmt->get_result()->fetch_assoc();

        $idStmt->close();

        if (!$savedParent) {
            throw new Exception('Unable to retrieve updated request.');
        }

        $workMasterId = (int)$editId;
        $uniqueId = $savedParent['unique_id'];
        $stage = (int)$savedParent['stage'];
        $status = (int)$savedParent['status'];

        // History records the new status/stage after the edit is saved.
        $historyAction = 'Updated';

        $successMessage =
            'Request updated successfully. Reference: ' . $uniqueId;

    } else {

        $result = $con->query("
            SELECT unique_id
            FROM prj_work_master
            WHERE unique_id REGEXP '^WRM[0-9]+$'
            ORDER BY CAST(SUBSTRING(unique_id, 4) AS UNSIGNED) DESC
            LIMIT 1
            FOR UPDATE
        ");

        $lastRow = $result->fetch_assoc();

        $lastId = $lastRow
            ? (int)substr($lastRow['unique_id'], 3)
            : 0;

        $uniqueId = 'WRM' . ($lastId + 1);

        $stage = 0;
        $status = 1;

        $parentSql = "
            INSERT INTO prj_work_master
                (
                    unique_id,
                    project_id,
                    org_id,
                    stage,
                    status,
                    created_by,
                    created_on,
                    remark
                )
            VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)
        ";

        $parentStmt = $con->prepare($parentSql);

        $parentStmt->bind_param(
            'siiiiis',
            $uniqueId,
            $project,
            $org,
            $stage,
            $status,
            $sessionid,
            $remark
        );

        $parentStmt->execute();

        $workMasterId = (int)$con->insert_id;

        $parentStmt->close();

        if ($workMasterId <= 0) {
            throw new Exception('Unable to create the work master record.');
        }

        $historyAction = 'Created';

        $successMessage =
            'Records saved successfully. Reference: ' . $uniqueId;
    }

    $existingChildSql = "
        SELECT id
        FROM prj_work_material
        WHERE work_master_id = ?
          AND material_id = ?
        LIMIT 1
    ";
    $existingChildStmt = $con->prepare($existingChildSql);

    $updateChildSql = "
        UPDATE prj_work_material
        SET alias = ?, hsn_code = ?, uom = ?
        WHERE id = ?
    ";
    $updateChildStmt = $con->prepare($updateChildSql);

    $insertChildSql = "
        INSERT INTO prj_work_material
            (
                work_master_id,
                material_id,
                alias,
                hsn_code,
                uom,
                created_on
            )
        VALUES (?, ?, ?, ?, ?, NOW())
    ";
    $insertChildStmt = $con->prepare($insertChildSql);

    foreach ($materialRows as $row) {
        $materialId = (int)$row['material_id'];
        $alias = $row['alias'];
        $hsn = $row['hsn_code'];
        $uom = $row['uom'];

        $existingChildStmt->bind_param(
            'ii',
            $workMasterId,
            $materialId
        );
        $existingChildStmt->execute();
        $existingChild = $existingChildStmt->get_result()->fetch_assoc();

        if ($existingChild) {
            $childId = (int)$existingChild['id'];
            $updateChildStmt->bind_param(
                'sssi',
                $alias,
                $hsn,
                $uom,
                $childId
            );
            $updateChildStmt->execute();
        } else {
            $insertChildStmt->bind_param(
                'iisss',
                $workMasterId,
                $materialId,
                $alias,
                $hsn,
                $uom
            );
            $insertChildStmt->execute();
        }
    }

    $existingChildStmt->close();
    $updateChildStmt->close();
    $insertChildStmt->close();

    insertWorkHistory(
        $con,
        $workMasterId,
        $historyAction,
        $stage,
        $status,
        $remark,
        $sessionid
    );

    $con->commit();

    jsonResponse(true, $successMessage, [
        'request_id' => $workMasterId,
        'unique_id' => $uniqueId
    ]);

} catch (Throwable $e) {

    if (isset($con) && $con instanceof mysqli) {
        try {
            $con->rollback();
        } catch (Throwable $rollbackError) {
            error_log(
                'Rollback error: ' . $rollbackError->getMessage()
            );
        }
    }

    error_log(
        'Virtual Material AJAX Error: ' . $e->getMessage()
    );

    jsonResponse(false, 'Database error: ' . $e->getMessage());
}
?>
