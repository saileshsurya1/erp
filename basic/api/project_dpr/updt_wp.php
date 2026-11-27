<?php
// ─── Error reporting FIRST before anything else ───────────────────────────────
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

// ─── Guard DB connection ──────────────────────────────────────────────────────
if (!isset($con) || !$con) {
    http_response_code(500);
    echo json_encode(["status" => "500", "message" => "DB connection failed: " . mysqli_connect_error()]);
    exit();
}

// ─── Read Input ───────────────────────────────────────────────────────────────
$data = json_decode(file_get_contents("php://input"), true);
if (empty($data)) $data = $_POST;

// ─── Validate auth ────────────────────────────────────────────────────────────
if (empty($data['user_id'])) {
    http_response_code(401);
    echo json_encode(["status" => "401", "message" => "Unauthorized. user_id is required."]);
    exit();
}

$check_uid = intval($data['user_id']);
$auth_res  = mysqli_query($con, "SELECT id FROM `mstr_emp` WHERE id = $check_uid AND status = '1' LIMIT 1");
if (!$auth_res || mysqli_num_rows($auth_res) === 0) {
    http_response_code(401);
    echo json_encode(["status" => "401", "message" => "Unauthorized. Invalid or inactive user."]);
    exit();
}

// ─── Validate required fields ─────────────────────────────────────────────────
$required = [
    'dpr_id', 'unique_id', 'project_id', 'sub_project_id',
    'did', 'bid', 'gid', 'vid', 'habitat',
    'sub_work_id', 'vendor_id', 'jo_no',
    'work_percent', 'work_remark'
];
foreach ($required as $field) {
    if (!isset($data[$field]) || (string)$data[$field] === '') {
        http_response_code(400);
        echo json_encode(["status" => "400", "message" => "Field '$field' is required."]);
        exit();
    }
}

// ─── Helpers ──────────────────────────────────────────────────────────────────
function esc($con, $val) {
    return mysqli_real_escape_string($con, (string)$val);
}
function numVal($val) {
    if (!isset($val) || $val === '' || $val === null) return '0';
    return (string)floatval($val);
}

// ─── Sanitize scalar inputs ───────────────────────────────────────────────────
$report_id          = esc($con, $data['user_id']);
$dpr_id             = intval($data['dpr_id']);
$unique_id          = esc($con, $data['unique_id']);
$project_id         = esc($con, $data['project_id']);
$sub_project_id     = esc($con, $data['sub_project_id']);
$did                = esc($con, $data['did']);
$bid                = esc($con, $data['bid']);
$gid                = esc($con, $data['gid']);
$vid                = esc($con, $data['vid']);
$habitat            = esc($con, $data['habitat']);
$sub_work_id        = esc($con, $data['sub_work_id']);
$vendor_id          = esc($con, $data['vendor_id']);
$jo_no              = esc($con, $data['jo_no']);
$work_percent       = esc($con, $data['work_percent']);
$work_remark        = esc($con, $data['work_remark']);
$activity           = esc($con, $data['activity'] ?? '');

$total_unit         = numVal($data['total_unit']         ?? '');
$wrkng_unit         = numVal($data['wrkng_unit']         ?? '');
$no_of_labour       = numVal($data['no_of_labour']       ?? '');  // "" → "0"
$work_value         = numVal($data['work_value']         ?? '');
$total_work_percent = numVal($data['total_work_percent'] ?? '');

$created_on  = date('Y-m-d H:i:s');
$ip_address  = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$url         = ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '');
$remark_main = 'Updated and Request Raised';

if ($activity === 'Completed') {
    $cmpl_dt    = $created_on;
    $cmplt_unit = $wrkng_unit;
} else {
    $cmpl_dt    = '';
    $cmplt_unit = '0';
}

// ─── Helper: get live stock ───────────────────────────────────────────────────
function getLiveStock($con, $mat_id, $vendor_id, $project_id, $sub_project_id, $exclude_uid = '') {
    $excl = ($exclude_uid !== '')
        ? " AND transac_refNo != '" . mysqli_real_escape_string($con, $exclude_uid) . "'"
        : '';

    $res = mysqli_query($con, "
        SELECT COALESCE(SUM(transac_receivedQty - transac_issuedQty), 0) AS total_stock
        FROM   `prj_vendor_material_transaction_svp`
        WHERE  transac_material   = '" . mysqli_real_escape_string($con, $mat_id)         . "'
          AND  transac_store      = '" . mysqli_real_escape_string($con, $vendor_id)      . "'
          AND  transac_project    = '" . mysqli_real_escape_string($con, $project_id)     . "'
          AND  transac_subProject = '" . mysqli_real_escape_string($con, $sub_project_id) . "'
          AND  transac_stat       = '1'
          $excl
    ");

    if ($res && mysqli_num_rows($res) > 0) {
        return floatval(mysqli_fetch_assoc($res)['total_stock']);
    }
    return 0.0;
}

// ─── Helper: insert one transaction row ──────────────────────────────────────
function insertTransaction($con, $mat_id, $qty, $category, $sub_work,
                            $project_id, $sub_project_id, $vendor_id,
                            $unique_id, $report_id, $created_on, $url) {
    $qty = floatval($qty);
    if ($qty <= 0) return;

    $s = function($v) use ($con) { return mysqli_real_escape_string($con, (string)$v); };

    mysqli_query($con, "
        INSERT INTO `prj_vendor_material_transaction_svp`
            (transac_material, transac_date, transac_receivedQty, transac_issuedQty,
             transac_with, transac_withType, transac_withProject, transac_withSubProject,
             transac_withBMS, transac_store, transac_project, transac_subProject,
             transac_BMS, transac_refNo, transac_category, transac_raisedBy,
             transac_approvedBy, transac_createdBy, transac_createdAt,
             transac_createdFrom, transac_stat)
        VALUES
            ('{$s($mat_id)}','{$s($created_on)}','0','$qty','DPR','DPR',
             '{$s($project_id)}','{$s($sub_project_id)}','{$s($sub_work)}',
             '{$s($vendor_id)}','{$s($project_id)}','{$s($sub_project_id)}',
             '{$s($sub_work)}','{$s($unique_id)}','{$s($category)}',
             '{$s($report_id)}','{$s($report_id)}','{$s($report_id)}',
             '{$s($created_on)}','{$s($url)}','0')
    ");
}

// ─── Begin transaction ────────────────────────────────────────────────────────
mysqli_autocommit($con, false);

try {

    // ── 1. Update main DPR work record ────────────────────────────────────────
    if (!mysqli_query($con, "
        UPDATE `prj_dpr_work`
        SET    `report_submit_by` = '$report_id',
               `approve`          = '0',
               `status`           = '1',
               `apprv_stage`      = '0',
               `approved_by`      = '0',
               `remarks`          = '$remark_main'
        WHERE  `id` = $dpr_id
    ")) {
        throw new Exception("Failed to update main DPR record: " . mysqli_error($con));
    }

    // ── 2. Update subwork record ──────────────────────────────────────────────
    if (!mysqli_query($con, "
        UPDATE `prj_dpr_subwork`
        SET    `project_name`      = '$project_id',
               `sub_prj_id`        = '$sub_project_id',
               `did`               = '$did',
               `bid`               = '$bid',
               `gid`               = '$gid',
               `vid`               = '$vid',
               `habitat`           = '$habitat',
               `total_unit`        = '$total_unit',
               `cmplt_unit`        = '$cmplt_unit',
               `wrkng_unit`        = '$wrkng_unit',
               `sub_work`          = '$sub_work_id',
               `vendor_name`       = '$vendor_id',
               `jo_no`             = '$jo_no',
               `no_of_labour`      = '$no_of_labour',
               `work_value`        = '$work_value',
               `work_percent`      = '$work_percent',
               `habi_work_percent` = '$total_work_percent',
               `activity`          = '$activity',
               `cmpl_dt`           = '$cmpl_dt',
               `work_remark`       = '$work_remark'
        WHERE  `dprwrk_id` = $dpr_id
    ")) {
        throw new Exception("Failed to update subwork: " . mysqli_error($con));
    }

    // ── 3. Supersede pending / on-hold approvals ──────────────────────────────
    mysqli_query($con, "
        UPDATE `prj_dpr_aprrove`
        SET    `status` = '98'
        WHERE  `dpr_id` = $dpr_id
          AND  (`status` = '2' OR `status` = '99')
    ");

    // ── 4. Insert new approval entry ──────────────────────────────────────────
    if (!mysqli_query($con, "
        INSERT INTO `prj_dpr_aprrove`
            (`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`,
             `remark`, `apvl_stage`, `dpr_id`, `ip_address`)
        VALUES
            ('$unique_id', 'Request Updated', '$report_id', '$created_on', '0',
             'Updated', '0', $dpr_id, '$ip_address')
    ")) {
        throw new Exception("Failed to insert approval entry: " . mysqli_error($con));
    }

    // ── 5. Materials loop ─────────────────────────────────────────────────────
    //
    // delete_flag mapping (YOUR FINAL REQUIREMENT):
    //   0 = soft-delete existing row  (id > 0 required)
    //   1 = update existing row       (id > 0 required)
    //   2 = insert new row            (id = 0, material_id + uom required)
    //
    $materials = isset($data['materials']) && is_array($data['materials'])
                 ? $data['materials']
                 : [];

    foreach ($materials as $mat) {

        $row_id      = intval($mat['id']          ?? 0);   // "" → 0 safely
        $material_id = trim((string)($mat['material_id'] ?? ''));
        $uom         = trim((string)($mat['uom']         ?? ''));
        $used_qty    = floatval($mat['used_qty']   ?? 0);
        $dmg_qty     = floatval($mat['dmg_qty']    ?? 0);
        $theft_qty   = floatval($mat['theft_qty']  ?? 0);
        $delete_flag = intval($mat['delete_flag']  ?? -1);

        // Only allow valid flags: 0, 1, 2 — skip anything else
        if (!in_array($delete_flag, [0, 1, 2])) {
            continue;
        }

        // Routing validation
        if ($delete_flag === 2 && $material_id === '') {
            continue; // insert new needs material_id
        }
        if (in_array($delete_flag, [0, 1]) && $row_id <= 0) {
            continue; // delete/update needs a valid DB row id
        }

        // ── delete_flag = 0: SOFT DELETE ─────────────────────────────────────
        if ($delete_flag === 0) {

            $fetch = mysqli_query($con, "
                SELECT material_name FROM `prj_dpr_material`
                WHERE id = $row_id LIMIT 1
            ");
            if ($fetch && mysqli_num_rows($fetch) > 0) {
                $db_mat_id = mysqli_real_escape_string($con, mysqli_fetch_assoc($fetch)['material_name']);

                // Soft delete the material row
                mysqli_query($con, "
                    UPDATE `prj_dpr_material`
                    SET    `status`     = '0',
                           `created_on` = '$created_on'
                    WHERE  `id`         = $row_id
                ");

                // Deactivate all transactions for this material in this DPR
                mysqli_query($con, "
                    UPDATE `prj_vendor_material_transaction_svp`
                    SET    `transac_stat` = '0'
                    WHERE  `transac_refNo`    = '$unique_id'
                      AND  `transac_material` = '$db_mat_id'
                ");
            }

        // ── delete_flag = 1: UPDATE EXISTING ─────────────────────────────────
        } elseif ($delete_flag === 1) {

            $old_q = mysqli_query($con, "
                SELECT material_name, sub_work FROM `prj_dpr_material`
                WHERE `id` = $row_id LIMIT 1
            ");
            if (!$old_q || mysqli_num_rows($old_q) === 0) continue;

            $old_row     = mysqli_fetch_assoc($old_q);
            $db_mat_id   = mysqli_real_escape_string($con, $old_row['material_name']);
            $db_sub_work = mysqli_real_escape_string($con, $old_row['sub_work'] ?? $sub_work_id);

            $total_stock = getLiveStock($con, $db_mat_id, $vendor_id, $project_id, $sub_project_id, $unique_id);
            $total_used  = $used_qty + $dmg_qty + $theft_qty;
            $pending_qty = $total_stock - $total_used;

            // Update quantities
            mysqli_query($con, "
                UPDATE `prj_dpr_material`
                SET    `used_quantity` = '$used_qty',
                       `quantity_dmg`  = '$dmg_qty',
                       `theft_qty`     = '$theft_qty',
                       `pndng_qty`     = '$pending_qty',
                       `created_on`    = '$created_on'
                WHERE  `id`            = $row_id
            ");

            // Reverse old transactions for this material + subwork
            mysqli_query($con, "
                UPDATE `prj_vendor_material_transaction_svp`
                SET    `transac_stat` = '0'
                WHERE  `transac_refNo`    = '$unique_id'
                  AND  `transac_material` = '$db_mat_id'
                  AND  `transac_withBMS`  = '$db_sub_work'
            ");

            // Insert fresh transactions
            insertTransaction($con, $db_mat_id, $used_qty,  'Material Used In dpr',
                              $db_sub_work, $project_id, $sub_project_id,
                              $vendor_id, $unique_id, $report_id, $created_on, $url);

            insertTransaction($con, $db_mat_id, $dmg_qty,   'Material Damage In dpr',
                              $db_sub_work, $project_id, $sub_project_id,
                              $vendor_id, $unique_id, $report_id, $created_on, $url);

            insertTransaction($con, $db_mat_id, $theft_qty, 'Material in Theft In dpr',
                              $db_sub_work, $project_id, $sub_project_id,
                              $vendor_id, $unique_id, $report_id, $created_on, $url);

        // ── delete_flag = 2: INSERT NEW ───────────────────────────────────────
        } elseif ($delete_flag === 2) {

            $new_mat_id = mysqli_real_escape_string($con, $material_id);
            $new_uom    = mysqli_real_escape_string($con, $uom);

            $new_stock      = getLiveStock($con, $new_mat_id, $vendor_id, $project_id, $sub_project_id);
            $new_total_used = $used_qty + $dmg_qty + $theft_qty;
            $new_pndng      = $new_stock - $new_total_used;

            // Insert new material row
            mysqli_query($con, "
                INSERT INTO `prj_dpr_material`
                    (`lastdpr_id`, `sub_work`, `material_name`, `uom`,
                     `used_quantity`, `quantity_dmg`, `theft_qty`, `pndng_qty`,
                     `unique_id`, `status`, `created_on`)
                VALUES
                    ($dpr_id, '$sub_work_id', '$new_mat_id', '$new_uom',
                     '$used_qty', '$dmg_qty', '$theft_qty', '$new_pndng',
                     '$unique_id', '1', '$created_on')
            ");

            // Insert transactions
            insertTransaction($con, $new_mat_id, $used_qty,  'Material Used In dpr',
                              $sub_work_id, $project_id, $sub_project_id,
                              $vendor_id, $unique_id, $report_id, $created_on, $url);

            insertTransaction($con, $new_mat_id, $dmg_qty,   'Material Damage In dpr',
                              $sub_work_id, $project_id, $sub_project_id,
                              $vendor_id, $unique_id, $report_id, $created_on, $url);

            insertTransaction($con, $new_mat_id, $theft_qty, 'Material in Theft In dpr',
                              $sub_work_id, $project_id, $sub_project_id,
                              $vendor_id, $unique_id, $report_id, $created_on, $url);
        }
    }

    // ── Commit ────────────────────────────────────────────────────────────────
    mysqli_commit($con);
    mysqli_autocommit($con, true);

    http_response_code(200);
    echo json_encode([
        "status"  => "200",
        "message" => "Work Update Submitted Successfully.",
        "dpr_id"  => $dpr_id,
    ]);

} catch (Exception $e) {

    mysqli_rollback($con);
    mysqli_autocommit($con, true);
    http_response_code(500);
    echo json_encode([
        "status"  => "500",
        "message" => "Failed: " . $e->getMessage(),
    ]);
}
?>