<?php
/**
 * API: Get Total Percent & Working Unit Calculation
 * File: get_ttl_prcnt_api.php
 * Method: POST
 *
 * type = "percent"   → required: pjd, spjd, did, bid, gid, vid, habitat, sub_work, vendor_name, jo_no
 * type = "calculate" → required: wrk_unt, untp, ttl_vlu, ttlw, shwp, cmp
 *                      optional: vendor_name, jo_no, sub_work, shw_vlu
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once('../../config.php');

// ─── Helper: Send JSON response and exit ─────────────────────────────────────
function sendResponse($status, $message, $data = []) {
    http_response_code((int)$status);
    echo json_encode(array_merge(
        ["status" => (string)$status, "message" => $message],
        $data
    ));
    exit();
}

// ─── Helper: Run query with error check ──────────────────────────────────────
function runQuery($con, $sql) {
    $result = mysqli_query($con, $sql);
    if (!$result) {
        sendResponse(500, "Database query failed: " . mysqli_error($con));
    }
    return $result;
}

// ─── Accept JSON or POST ──────────────────────────────────────────────────────
$data = json_decode(file_get_contents("php://input"), true);
if (empty($data)) $data = $_POST;

// ─── Validate type ────────────────────────────────────────────────────────────
if (empty($data['type'])) {
    sendResponse(400, "type is required. (percent | calculate)");
}

$type = trim($data['type']);

switch ($type) {

    // =========================================================================
    // TYPE: percent
    // Table  : prj_dpr_subwork (alias x)
    // Table  : prj_dpr_work    (alias y)
    // Columns: x.project_name, x.sub_prj_id, x.did, x.bid, x.gid, x.vid
    //          x.habitat, x.sub_work, x.vendor_name, x.jo_no
    //          x.work_percent, x.work_value, x.wrkng_unit, x.activity
    //          y.unique_id, y.approve
    // Original echo: $wpc.'*'.$wpt.'*'.$wptn.'*'.$wpvl.'*'.$allwrk
    // jQuery mapping:
    //   unit_id[0] → $("#ttl_prcnt").val()    → total_work_percent
    //   unit_id[1] → $("#shw_pct").text()      → show_percent
    //   unit_id[2] → $("#shw_pctn").val()      → show_percent_input
    //   unit_id[3] → $("#shw_vlu").text()      → show_value
    //   unit_id[4] → $("#ttl_wrk_unt").val()   → total_working_unit
    // =========================================================================
    case 'percent':

        // ── Validate ──────────────────────────────────────────────────────────
        $required = ['pjd','spjd','did','bid','gid','vid','habitat','sub_work','vendor_name','jo_no'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || trim($data[$field]) === '') {
                sendResponse(400, "$field is required for type=percent.");
            }
        }

        // ── Sanitize ──────────────────────────────────────────────────────────
        $pjd         = intval($data['pjd']);
        $spjd        = intval($data['spjd']);
        $did         = mysqli_real_escape_string($con, trim($data['did']));
        $bid         = mysqli_real_escape_string($con, trim($data['bid']));
        $gid         = mysqli_real_escape_string($con, trim($data['gid']));
        $vid         = mysqli_real_escape_string($con, trim($data['vid']));
        $habitat     = mysqli_real_escape_string($con, trim($data['habitat']));
        $sub_work    = mysqli_real_escape_string($con, trim($data['sub_work']));
        $vendor_name = mysqli_real_escape_string($con, trim($data['vendor_name']));
        $jo_no       = mysqli_real_escape_string($con, trim($data['jo_no']));

        if ($pjd <= 0 || $spjd <= 0) {
            sendResponse(400, "pjd and spjd must be valid positive integers.");
        }

        // ── Base WHERE clause (shared across all 3 queries) ───────────────────
        // Table columns used:
        // prj_dpr_subwork : project_name, sub_prj_id, did, bid, gid, vid
        //                   habitat, sub_work, vendor_name, jo_no
        // prj_dpr_work    : unique_id, approve
        $base_where = "FROM `prj_dpr_subwork` x
                       JOIN (
                           SELECT unique_id, MAX(approve) AS approve
                           FROM `prj_dpr_work`
                           GROUP BY unique_id
                       ) y ON x.unique_id = y.unique_id
                       WHERE x.project_name = $pjd
                         AND x.sub_prj_id   = $spjd
                         AND x.did          = '$did'
                         AND x.bid          = '$bid'
                         AND x.gid          = '$gid'
                         AND x.vid          = '$vid'
                         AND x.habitat      = '$habitat'
                         AND x.sub_work     = '$sub_work'
                         AND x.vendor_name  = '$vendor_name'
                         AND x.jo_no        = '$jo_no'
                         AND y.approve     != '6'";

        // ── Query 1: SUM(work_percent) ────────────────────────────────────────
        $res1  = runQuery($con, "SELECT SUM(x.work_percent) as wpcnt $base_where");
        $fetc1 = mysqli_fetch_object($res1);
        $wpc   = isset($fetc1->wpcnt) ? $fetc1->wpcnt : '0';

        // ── Query 2: SUM(work_value) ──────────────────────────────────────────
        $res2  = runQuery($con, "SELECT SUM(x.work_value) as wpvlu $base_where");
        $fetc2 = mysqli_fetch_object($res2);
        $wpvl  = isset($fetc2->wpvlu) ? $fetc2->wpvlu : '0';

        // ── Query 3: SUM(wrkng_unit) where activity = Completed ───────────────
        $res3   = runQuery($con, "SELECT SUM(x.wrkng_unit) as wrku $base_where AND x.activity = 'Completed'");
        $fetc3  = mysqli_fetch_object($res3);
        $allwrk = isset($fetc3->wrku) ? $fetc3->wrku : '0';

        sendResponse(200, "Work percent fetched successfully.", [
            "total_work_percent" => $wpc,    // unit_id[0] → $("#ttl_prcnt").val()
            "show_percent"       => $wpc,    // unit_id[1] → $("#shw_pct").text()
            "show_percent_input" => $wpc,    // unit_id[2] → $("#shw_pctn").val()
            "show_value"         => $wpvl,   // unit_id[3] → $("#shw_vlu").text()
            "total_working_unit" => $allwrk, // unit_id[4] → $("#ttl_wrk_unt").val()
        ]);
        break;

    // =========================================================================
    // TYPE: calculate
    // Table  : prj_joborder_req      (alias r)
    // Table  : prj_joborder_req_dtls (alias d)
    // Columns: r.jon, r.vendor, r.uniqval
    //          d.uniqcode, d.bm, d.total
    // Original echo: $clc.'*'.$formatted_vlut.'*'.$clc
    // jQuery mapping:
    //   unit_id[0] → $("#work_percent").val()  → work_percent
    //   unit_id[1] → $("#work_value").val()    → work_value
    //   unit_id[2] → $("#work_percent1").val() → work_percent_copy
    // =========================================================================
    case 'calculate':

        // ── Validate ──────────────────────────────────────────────────────────
        $required = ['wrk_unt','untp','ttl_vlu','ttlw','shwp','cmp'];
        foreach ($required as $field) {
            if (!isset($data[$field])) {
                sendResponse(400, "$field is required for type=calculate.");
            }
        }

        // ── Sanitize ──────────────────────────────────────────────────────────
        $wrk_unt     = floatval($data['wrk_unt']);
        $untp        = floatval($data['untp']);
        $ttl_vlu     = floatval($data['ttl_vlu']);
        $ttlw        = floatval($data['ttlw']);
        $shwp        = floatval($data['shwp']);
        $cmp         = floatval($data['cmp']);
        $vendor_name = isset($data['vendor_name']) ? mysqli_real_escape_string($con, trim($data['vendor_name'])) : '';
        $jo_no       = isset($data['jo_no'])        ? mysqli_real_escape_string($con, trim($data['jo_no']))       : '';
        $sub_work    = isset($data['sub_work'])      ? mysqli_real_escape_string($con, trim($data['sub_work']))    : '';
        $shw_vlu     = isset($data['shw_vlu'])       ? floatval($data['shw_vlu'])                                 : 0;

        // ── Calculate ─────────────────────────────────────────────────────────
        $new_work_percent = $wrk_unt * $untp;
        $clc  = 0;
        $clc1 = 0;
        $vlut = 0;

        if ($wrk_unt > 0) {

            if (abs($cmp - $wrk_unt) < 0.0001) {
                // ── Completion Case ───────────────────────────────────────────
                $lftw1 = 100 - $shwp;
                $clc1  = $lftw1;
                $clc   = number_format($lftw1, 2);

                if (!empty($jo_no) && !empty($vendor_name) && !empty($sub_work)) {
                    // Table  : prj_joborder_req      → r.jon, r.vendor, r.uniqval
                    // Table  : prj_joborder_req_dtls → d.uniqcode, d.bm, d.total
                    $jo_res  = runQuery($con, "SELECT SUM(d.total) as total_amount
                                               FROM `prj_joborder_req` r
                                               INNER JOIN `prj_joborder_req_dtls` d ON r.uniqval = d.uniqcode
                                               WHERE r.jon    = '$jo_no'
                                                 AND r.vendor = '$vendor_name'
                                                 AND d.bm     = '$sub_work'");
                    $jo_data = mysqli_fetch_object($jo_res);

                    if ($jo_data && isset($jo_data->total_amount) && floatval($jo_data->total_amount) > 0) {
                        $vlut = floatval($jo_data->total_amount) - $shw_vlu;
                        if ($vlut < 0) $vlut = 0;
                    } else {
                        // Fallback
                        $vlut = ($clc1 * $ttl_vlu) / 100;
                    }
                } else {
                    // Fallback
                    $vlut = ($clc1 * $ttl_vlu) / 100;
                }

            } else {
                // ── Partial Case ──────────────────────────────────────────────
                $clc1 = $new_work_percent;
                $clc  = number_format($new_work_percent, 2);
                $vlut = ($clc1 * $ttl_vlu) / 100;
            }

        } else {
            $clc  = '0.00';
            $vlut = 0;
        }

        sendResponse(200, "Calculation done successfully.", [
            "work_percent"      => $clc,                    // unit_id[0] → $("#work_percent").val()
            "work_value"        => number_format($vlut, 2), // unit_id[1] → $("#work_value").val()
            "work_percent_copy" => $clc,                    // unit_id[2] → $("#work_percent1").val()
        ]);
        break;

    // =========================================================================
    default:
        sendResponse(400, "Invalid type. Use: percent | calculate");
}
?>