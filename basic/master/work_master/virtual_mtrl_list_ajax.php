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
        SELECT pm.id
        FROM prj_material pm
        INNER JOIN prj_category c
            ON pm.category_id = c.id
        WHERE pm.id = ?
          AND LOWER(TRIM(c.name)) = 'virtual'
          AND pm.material_name IS NOT NULL
          AND TRIM(pm.material_name) <> ''
          AND pm.status <> 6
          AND c.status = '1'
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

        if (!in_array((int)$request['status'], [0, 3], true)) {
        jsonResponse(
        false,
        'Only pending or recheck requests can be edited.'
    );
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
    $seenIds = [];

    foreach ($materials as $index => $value) {

        $materialId = filter_var(
            $value,
            FILTER_VALIDATE_INT
        );

        $alias = trim((string)($aliases[$index] ?? ''));
        $uom = trim((string)($uoms[$index] ?? ''));
        $hsn = trim((string)($hsns[$index] ?? ''));

        if (
            $materialId === false ||
            $materialId === null ||
            $materialId <= 0 ||
            $uom === '' ||
            $hsn === ''
        ) {
            jsonResponse(
                false,
                'Please check Material, UOM and HSN Code in row ' .
                ($index + 1) . '.'
            );
        }

        if (isset($seenIds[$materialId])) {
            jsonResponse(false, 'Duplicate materials are not allowed.');
        }

        $seenIds[$materialId] = true;

        $materialRows[] = [
            'material_id' => (int)$materialId,
            'alias' => $alias,
            'uom' => $uom,
            'hsn_code' => $hsn
        ];
    }

    foreach ($materialRows as $index => $row) {
        if (!validateVirtualMaterial($con, $row['material_id'])) {
            jsonResponse(
                false,
                'Invalid Virtual Material in row ' . ($index + 1) . '.'
            );
        }
    }

 
    $con->begin_transaction();

    if ($editId > 0) {

        $checkSql = "
            SELECT id, status, stage, project_id, org_id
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

       if (!in_array((int)$existingRequest['status'], [0, 3], true)) {
    throw new Exception(
        'Only pending or recheck requests can be edited.'
    );
}
        /*
         * When a Recheck request is edited and resubmitted, return it
         * to the pending workflow. Keep ordinary pending requests'
         * existing workflow state unchanged.
         */
        $updatedStatus = (int)$existingRequest['status'];
        $updatedStage = (int)$existingRequest['stage'];

        if ($updatedStatus === 3) {
            $updatedStatus = 0; // Pending after the requester fixes the record.
            $updatedStage = 0;  // Restart from the first approval stage.
        }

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

        /*
         * Remove old child material rows.
         */
        $deleteStmt = $con->prepare(
            'DELETE FROM prj_work_material WHERE work_master_id = ?'
        );

        $deleteStmt->bind_param('i', $editId);
        $deleteStmt->execute();
        $deleteStmt->close();

        /*
         * Retrieve request reference and current workflow values.
         */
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
        $status = 0;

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


    $childSql = "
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

    $childStmt = $con->prepare($childSql);

    foreach ($materialRows as $row) {

        $materialId = $row['material_id'];
        $alias = $row['alias'];
        $hsn = $row['hsn_code'];
        $uom = $row['uom'];

        $childStmt->bind_param(
            'iisss',
            $workMasterId,
            $materialId,
            $alias,
            $hsn,
            $uom
        );

        $childStmt->execute();
    }

    $childStmt->close();

 
    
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