<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config.php';

$data = json_decode(file_get_contents("php://input"));

function getDistance($lat1, $lon1, $lat2, $lon2) {
    $pi80 = M_PI / 180;
    $lat1 *= $pi80;
    $lon1 *= $pi80;
    $lat2 *= $pi80;
    $lon2 *= $pi80;

    $r = 6372.797; // mean radius of Earth in km
    $dlat = $lat2 - $lat1;
    $dlon = $lon2 - $lon1;
    $a = sin($dlat / 2) * sin($dlat / 2) + cos($lat1) * cos($lat2) * sin($dlon / 2) * sin($dlon / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    return $r * $c;
}

/* Parse State / Pincode out of a free-text address
   like "87a, New Jail Road, Madurai, Tamil Nadu, India - 625016" */
function parseAddressComponents($address) {
    $result = array('state' => '', 'pincode' => '');
    if (!$address) return $result;

    $address = trim($address);

    if (preg_match('/(\d{6})\s*$/', $address, $m)) {
        $result['pincode'] = $m[1];
        $address = preg_replace('/(\d{6})\s*$/', '', $address);
    }
    $address = rtrim($address, " -\t\n\r\0\x0B");

    $parts = array_map('trim', explode(',', $address));
    $parts = array_values(array_filter($parts, function ($p) { return $p !== ''; }));

    if (!empty($parts) && strcasecmp(end($parts), 'India') == 0) {
        array_pop($parts);
    }

    if (!empty($parts)) $result['state'] = end($parts);

    return $result;
}

/* Fetch the employee's active assigned-location row once for this request. */
function fetchAssignedLocationRow($con, $emp_id, $pdate) {
    $safeEmp   = mysqli_real_escape_string($con, $emp_id);
    $safePdate = mysqli_real_escape_string($con, $pdate);

    $locQ = mysqli_query($con,
        "SELECT ofc_lat, ofc_long, ofc_rad, wrk_lat, wrk_long, wrk_rad
         FROM sf_emp_loc_mstr
         WHERE emp_name = '$safeEmp'
           AND status = '1'
           AND actv_date <= '$safePdate'
         ORDER BY actv_date DESC
         LIMIT 1");

    if (!$locQ || mysqli_num_rows($locQ) == 0) return null;
    return mysqli_fetch_object($locQ);
}

/* Outside-radius check against the pre-fetched assigned-location row. */
function isPointOutsideAssignedRadiusFromRow($loc, $checkLat, $checkLng) {
    if ($checkLat === null || $checkLat === '' || $checkLng === null || $checkLng === '') {
        return 'no_record';
    }
    if (!$loc) return 'no_record';

    $candidates = array(
        array('lat' => $loc->ofc_lat, 'lng' => $loc->ofc_long, 'radius' => $loc->ofc_rad),
        array('lat' => $loc->wrk_lat, 'lng' => $loc->wrk_long, 'radius' => $loc->wrk_rad),
    );

    foreach ($candidates as $c) {
        if ($c['lat'] !== null && $c['lat'] !== '' &&
            $c['lng'] !== null && $c['lng'] !== '' &&
            $c['radius'] !== null && $c['radius'] !== '') {
            $distM   = getDistance((float)$c['lat'], (float)$c['lng'], (float)$checkLat, (float)$checkLng) * 1000;
            $radiusM = (float)$c['radius'] * 1000;
            if ($distM <= $radiusM) return false;
        }
    }

    return true;
}

/* ── ADDED: ported from daily_travel.php's per-row loop.
   Looks up the employee's department once (the whole result set is for a
   single $user_id, so this only needs to run once, not per row like the
   original did). ── */
function fetchDeptName($con, $user_id) {
    $safeUser = mysqli_real_escape_string($con, $user_id);

    $sqlEmp = "SELECT * FROM mstr_emp WHERE id = '$safeUser'";
    $queryEmp = mysqli_query($con, $sqlEmp);
    $fetchUserDeta = $queryEmp ? mysqli_fetch_object($queryEmp) : null;
    if (!$fetchUserDeta) return '';

    if ($fetchUserDeta->mstr_ref_id != 0) {
        $condition = "hr_employee_service_register.ref_id = " . (int)$fetchUserDeta->mstr_ref_id;
    } else {
        $condition = "hr_employee_service_register.emp_name = '" . $safeUser . "'";
    }

    $sqlDept = "SELECT hr_department.dept_name FROM hr_department 
                INNER JOIN hr_employee_service_register ON hr_department.id = hr_employee_service_register.department_id
                WHERE $condition";
    $queryDept = mysqli_query($con, $sqlDept);
    $fetchDepartDeta = $queryDept ? mysqli_fetch_object($queryDept) : null;

    return $fetchDepartDeta ? $fetchDepartDeta->dept_name : '';
}

/* ── ADDED: ported from daily_travel.php. For a single lat/lng, finds a
   matching planned stoppage (api_sur_stoppage, stage 2) first; if none
   matches, falls back to the nearest api_sur_upstoppage within 200m.
   Returns everything the original two while-loops used to compute. ── */
function matchStoppageForPoint($con, $lat, $lng) {
    $out = array(
        'flgg' => 0,
        'stoppage_name' => '',
        'stoppage_address' => '',
        'flg' => 0,
        'appr' => 0,
        'upstoppage_name' => '',
        'unid' => '',
        'stoppagePur' => '',
        'stoppageCat' => '',
        'upstoppage_purpose' => '',
        // ── ADDED: keep the matched distance, needed to rebuild $dtls below ──
        'dist' => 0,
    );

    $sqlPlanned = "SELECT * FROM api_sur_stoppage WHERE stoppage_stage = 2";
    $queryPlanned = mysqli_query($con, $sqlPlanned);
    while ($fetchStoppage = mysqli_fetch_object($queryPlanned)) {
        $dist = getDistance($fetchStoppage->stoppage_lat, $fetchStoppage->stoppage_lng, $lat, $lng) * 1000;
        if ($dist <= $fetchStoppage->stoppage_radius) {
            $out['flgg'] = 1;
            $out['stoppage_name'] = $fetchStoppage->stoppage_name;
            $out['stoppage_address'] = $fetchStoppage->stoppage_address;
            $out['dist'] = $dist;
            break;
        }
    }

    if ($out['flgg'] == 0) {
        $sqlUnplanned = "SELECT * FROM api_sur_upstoppage";
        $queryUnplanned = mysqli_query($con, $sqlUnplanned);
        while ($fetchStoppage = mysqli_fetch_object($queryUnplanned)) {
            $dist = getDistance($fetchStoppage->upstoppage_lat, $fetchStoppage->upstoppage_lng, $lat, $lng) * 1000;
            if ($dist <= 200) {
                $out['flg'] = 1;
                $out['appr'] = ($fetchStoppage->status != '2') ? 0 : 1;
                $out['upstoppage_name'] = !empty($fetchStoppage->upstoppage_name) ? $fetchStoppage->upstoppage_name : null;
                $out['unid'] = $fetchStoppage->upstoppage_id;
                $out['stoppagePur'] = $fetchStoppage->stoppagePur;
                $out['stoppageCat'] = $fetchStoppage->stoppageCat;
                $out['upstoppage_purpose'] = $fetchStoppage->upstoppage_purpose;
                $out['dist'] = $dist;
                break;
            }
        }
    }

    return $out;
}

/* ── ADDED: ported from daily_travel.php — exact lat/lng match against
   dpr_all_stoppage, used to pick up unallid/imgid for a point. This is a
   *separate* lookup from the imgid the main SELECT already returns via
   dpr_all_stoppage.upstoppage_id = api_user_location.id — this one matches
   purely on coordinates instead, exactly like the original. ── */
function fetchDprAllStoppageByLatLng($con, $lat, $lng) {
    $safeLat = mysqli_real_escape_string($con, $lat);
    $safeLng = mysqli_real_escape_string($con, $lng);

    $out = array('unallid' => null, 'imgid' => null);

    $sql = "SELECT * FROM dpr_all_stoppage WHERE upstoppage_lat='$safeLat' AND upstoppage_lng='$safeLng'";
    $query = mysqli_query($con, $sql);
    if ($query && mysqli_num_rows($query) > 0) {
        while ($fetchStoppagedlldtls = mysqli_fetch_object($query)) {
            $out['unallid'] = $fetchStoppagedlldtls->upstoppage_id;
            $out['imgid'] = $fetchStoppagedlldtls->imgid;
        }
    }

    return $out;
}

/* ── ADDED: ported from daily_travel.php — resolves a master_type_dtls id
   to its mstr_type_name, no parent_name filter (literal port). ── */
function fetchMasterTypeName($con, $id) {
    if ($id === '' || $id === null) return '';
    $safeId = mysqli_real_escape_string($con, $id);
    $sql = "SELECT * FROM master_type_dtls WHERE id = '$safeId'";
    $query = mysqli_query($con, $sql);
    $fetchDeta = $query ? mysqli_fetch_object($query) : null;
    return $fetchDeta ? $fetchDeta->mstr_type_name : '';
}

$result = array();

if (!empty($data->user_id) && !empty($data->auth) && !empty($data->date)) {

    // ── FIXED: escape all client-supplied values before use in SQL ──
    $user_id = mysqli_real_escape_string($con, $data->user_id);
    $auth    = mysqli_real_escape_string($con, $data->auth);
    $date    = mysqli_real_escape_string($con, $data->date);

    $sql1 = "SELECT * FROM mstr_emp WHERE id = '$user_id' AND auth_key = '$auth'";
    $result1 = mysqli_query($con, $sql1);
    $count1 = $result1 ? mysqli_num_rows($result1) : 0;
    $resultset = array();

    if ($count1 > 0) {

        $sql = "SELECT 
    api_user_location.id,
    api_user_location.user_id,
    api_user_location.date,
    api_user_location.latitude,
    api_user_location.longitude,
    api_user_location.created_on,
    api_user_location.end_time,
    api_user_location.time_taken,
    api_user_location.identified_stopage,
    api_user_location.status,
    api_user_location.stopage_type,
    api_user_location.stopage_purpose,
    api_user_location.stopage_stat,
    api_user_location.unplannedstop_address,
    dpr_all_stoppage.upstoppage_name as unplannedstname,
    dpr_all_stoppage.imgid,
    image_device_information.langitude,
    image_device_information.longitude as longit,
    image_device_information.address,
    image_device_information.user_pic,
    image_device_information.device_id,
    image_device_information.brand,
    image_device_information.model,
    image_device_information.created_at,
    image_device_information.click_date,
    image_device_information.click_time,
    api_sur_upstoppage.upstoppage_id,
    api_sur_upstoppage.upstoppage_name,

    /* ── salesdpr_all_stoppage fields (explicit, aliased to avoid collisions) ── */
    salesdpr_all_stoppage.id AS sales_id,
    salesdpr_all_stoppage.upstoppage_id AS sales_upstoppage_id,
    salesdpr_all_stoppage.state,
    salesdpr_all_stoppage.district,
    salesdpr_all_stoppage.block,
    salesdpr_all_stoppage.phone,
    salesdpr_all_stoppage.visit_status,
    salesdpr_all_stoppage.interest_status,
    salesdpr_all_stoppage.pinCode,
    salesdpr_all_stoppage.asmBdmName,
    salesdpr_all_stoppage.rsmName,
    salesdpr_all_stoppage.zsmName,
    salesdpr_all_stoppage.productDiscuss,
    salesdpr_all_stoppage.existingRelation,
    salesdpr_all_stoppage.pptPresentation,
    salesdpr_all_stoppage.brandDealing1,
    salesdpr_all_stoppage.brandDealing2,
    salesdpr_all_stoppage.brandDealing3,
    salesdpr_all_stoppage.successChance,
    salesdpr_all_stoppage.closeOrLost,

    /* ── master_type_dtls resolved labels, matches dpr_approve.php's Details modal ── */
    master_type_dtls_pur.mstr_type_name          AS stoppagePur_name,
    master_type_dtls_cat.mstr_type_name          AS stoppageCat_name,
    master_type_dtls_leadsource.mstr_type_name   AS leadSource_name,
    master_type_dtls_discussionfor.mstr_type_name AS discussionFor_name,
    master_type_dtls_businesscat.mstr_type_name  AS businessCatMarket_name,
    master_type_dtls_majorhurdles.mstr_type_name AS majorHurdles_name

FROM 
    api_user_location
LEFT JOIN 
    dpr_all_stoppage 
    ON dpr_all_stoppage.upstoppage_id = api_user_location.id
LEFT JOIN 
    salesdpr_all_stoppage
    ON salesdpr_all_stoppage.upstoppage_id = api_user_location.id
LEFT JOIN 
    image_device_information 
    ON image_device_information.id = dpr_all_stoppage.imgid 
LEFT JOIN 
    api_sur_upstoppage  
    ON api_sur_upstoppage.upstoppage_lat = dpr_all_stoppage.upstoppage_lat
    AND api_sur_upstoppage.upstoppage_lng = dpr_all_stoppage.upstoppage_lng

/* ── stoppage purpose / category: sourced from api_user_location, matched on id only
     (parent_name filter dropped — was silently failing the match; add it back once
     the exact parent_name string is confirmed against your master_type_dtls data) ── */
LEFT JOIN 
    master_type_dtls AS master_type_dtls_pur 
    ON CAST(master_type_dtls_pur.id AS CHAR) = CAST(NULLIF(api_user_location.stoppagePur, '') AS CHAR)
LEFT JOIN 
    master_type_dtls AS master_type_dtls_cat 
    ON CAST(master_type_dtls_cat.id AS CHAR) = CAST(NULLIF(api_user_location.stoppageCat, '') AS CHAR)

/* ── sales-form dropdown labels: sourced from salesdpr_all_stoppage, matched on id + parent_name ── */
LEFT JOIN 
    master_type_dtls AS master_type_dtls_leadsource 
    ON master_type_dtls_leadsource.id = salesdpr_all_stoppage.leadSource
    AND master_type_dtls_leadsource.parent_name = 'master-leadsource'
LEFT JOIN 
    master_type_dtls AS master_type_dtls_discussionfor 
    ON master_type_dtls_discussionfor.id = salesdpr_all_stoppage.discussionFor
    AND master_type_dtls_discussionfor.parent_name = 'master-discussionfor'
LEFT JOIN 
    master_type_dtls AS master_type_dtls_businesscat 
    ON master_type_dtls_businesscat.id = salesdpr_all_stoppage.businessCatMarket
    AND master_type_dtls_businesscat.parent_name = 'master-businescataspermarket'
LEFT JOIN 
    master_type_dtls AS master_type_dtls_majorhurdles 
    ON master_type_dtls_majorhurdles.id = salesdpr_all_stoppage.majorHurdles
    AND master_type_dtls_majorhurdles.parent_name = 'master-majorhurdles'

WHERE 
    api_user_location.user_id = '$user_id' 
    AND api_user_location.date = '$date'
    AND TIMESTAMPDIFF(SECOND, api_user_location.created_on, api_user_location.end_time) > 600";
    /* ── ADDED: same '> 10 minutes' rule daily_travel.php applies via
       $seconds = strtotime(end_time) - strtotime(created_on); if ($seconds > 600).
       Keeping this in SQL (rather than filtering the PHP array after fetch)
       so the row count returned by the API matches the page's count exactly. ── */

        // ── FIXED: user_id/date already escaped above; $sql now safe ──
        $res = $con->query($sql);
        $UnplannedStoppage = $res ? $res->fetch_all(MYSQLI_ASSOC) : array();

        // ── ADDED: geo-fence highlight + address-parsing fallback,
        // matching the parity between daily_travel.php and the
        // unplanned-stoppage listing API ──
        $assignedLocRow = fetchAssignedLocationRow($con, $user_id, $date);

        /* ── ADDED: department lookup, ported from daily_travel.php.
           Done once outside the loop since every row in $UnplannedStoppage
           belongs to the same $user_id (the query already filters on it) —
           no need to repeat this query per row like the original did. ── */
        $dept_name = fetchDeptName($con, $user_id);

        foreach ($UnplannedStoppage as &$row) {
            $outsideResult = isPointOutsideAssignedRadiusFromRow(
                $assignedLocRow, $row['latitude'], $row['longitude']
            );
            $row['isHighlighted'] = ($outsideResult === true);

            $parsedAddr = parseAddressComponents(
                isset($row['unplannedstop_address']) ? $row['unplannedstop_address'] : ''
            );

            // Prefer the sales-form value if present, otherwise fall back
            // to the value parsed out of the free-text stop address —
            // same precedence used in the daily_travel.php Update modal.
            if (empty($row['state'])) {
                $row['state'] = $parsedAddr['state'];
            }
            if (empty($row['pinCode'])) {
                $row['pinCode'] = $parsedAddr['pincode'];
            }

            /* ── ADDED: ported from daily_travel.php's UnplannedStoppage loop.
               Field names below are kept IDENTICAL to daily_travel.php's
               output ($result123[$i][...]) on purpose — the Android app
               already parses that shape, so this API now returns the same
               keys instead of new ones, and overwrites a few SQL-sourced
               columns (upstoppage_name, imgid) where the two logics
               disagree, matching the old precedence exactly. ── */
            $row['dept_name'] = $dept_name; // not present in old JSON; harmless extra, drop if Android is strict

            $match = matchStoppageForPoint($con, $row['latitude'], $row['longitude']);

            $row['stoppagePur'] = $match['flg'] ? $match['stoppagePur'] : '';
            $row['stoppageCat'] = $match['flg'] ? $match['stoppageCat'] : '';
            $row['getpur'] = $match['flg'] ? fetchMasterTypeName($con, $match['stoppagePur']) : null;
            $row['getcat'] = $match['flg'] ? fetchMasterTypeName($con, $match['stoppageCat']) : null;
            // overwrites the SQL-joined upstoppage_name (that one was matched
            // via dpr_all_stoppage's lat/lng, this is the nearest-match scan —
            // same source daily_travel.php used)
            $row['upstoppage_name'] = $match['flg'] ? $match['upstoppage_name'] : '';
            $row['unid'] = $match['flg'] ? $match['unid'] : '';

            /* $dtls, same precedence as before: planned match > unplanned
               match (pending-approval override) > outside-radius highlight >
               identified_stopage > default "Un-Planned Stoppage". */
            if ($match['flgg'] == 1) {
                $row['stoppagedtls'] = "<b>" . round($match['dist'], 0) . "</b> Meter Away from <b>" . $match['stoppage_name'] . "</b><br>";
            } else if ($match['flg'] == 1) {
                $row['stoppagedtls'] = "<b>" . round($match['dist'], 0) . "</b> Meter Away from <b>" . $match['upstoppage_name'] . "</b><br>";
                if ($match['appr'] == 0) {
                    $row['stoppagedtls'] = '<b><i>Pending for approval</i></b>';
                }
            } else if ($row['isHighlighted']) {
                $row['stoppagedtls'] = "Outside assigned location radius";
            } else if (!empty($row['identified_stopage'])) {
                $row['stoppagedtls'] = $row['identified_stopage'];
            } else {
                $row['stoppagedtls'] = "Un-Planned Stoppage";
            }

            /* $add fallback chain, then written back into stopage_purpose —
               matches daily_travel.php's $result123[$i]['stopage_purpose'] = $add; */
            if (!empty($row['stopage_purpose'])) {
                $add = $row['stopage_purpose'];
            } elseif ($match['flgg'] == 1) {
                $add = $match['stoppage_address'];
            } elseif ($match['flg'] == 1) {
                $add = $match['upstoppage_purpose'];
            } else {
                $add = '';
            }
            $row['stopage_purpose'] = $add;

            /* $unallid / $imgid via exact lat/lng match on dpr_all_stoppage —
               overwrites the id-joined `imgid` the main SELECT returned,
               matching daily_travel.php's precedence (that query used the
               same lat/lng lookup for both fields). */
            $dprMatch = fetchDprAllStoppageByLatLng($con, $row['latitude'], $row['longitude']);
            $row['unallid'] = $dprMatch['unallid'];
            $row['imgid']   = $dprMatch['imgid'];

            /* $updatests, same condition as daily_travel.php */
            if (($row['upstoppage_name'] == '' || $row['identified_stopage'] == '') && $row['stopage_type'] != 'Personal') {
                $row['updatests'] = 'UPDATE';
            } else {
                $row['updatests'] = 'EDIT';
            }

            // alias to match the old lowercase key Android expects
            $row['pincode'] = isset($row['pinCode']) ? $row['pinCode'] : '';
        }
        unset($row);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['UnplannedStoppage'] = $UnplannedStoppage;
    } else {
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";
        $result['resultset'] = $resultset;
    }

} else {
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);