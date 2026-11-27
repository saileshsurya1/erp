<?php
/*
 * Helper for the "Approve Rent Approval" list (page + ajax).
 * Same idea as approve_pending_assign_helper.php of the Hitomi module:
 * the browser sends only filter values, the SQL is built here on the server.
 */
require_once(__DIR__ . '/count_function.php');

/* menu id of this page */
function rent_list_menu_id($con)
{
    $url    = "rent/rent_approval/approve_rent_apprvl.php?rent_type=pending";
    $menuid = getMenuById($con, $url);
    if (empty($menuid)) {
        $menuid = getMenuById($con, "basic/" . $url);
    }
    return $menuid;
}

/* ids of the requests that are pending with the logged-in user (gettotal_pendingcount based) */
function rent_pending_ids($con, $menuid)
{
    $ids = array();
    $rs  = mysqli_query($con, "SELECT x.`id` FROM `rent_approval` x WHERE x.`status`='1' AND x.`check_status` IN ('0','2')");
    while ($rs && $row = mysqli_fetch_object($rs)) {
        $one = gettotal_pendingcount(
            $con,
            'rent_approval',      // main table
            'check_status',       // main table status
            'stage_no',           // main table stage
            $menuid,
            'sub_prj_id',         // main table sub project
            'req_no_rt_by',       // main table created by
            'rent_apprvl_stgs',   // history table
            'id',
            $row->id,
            'rent_apprvl_stgs',
            'rent_req_id',        // history parent id
            'approved_by',        // history approver
            'check_status',       // history status
            'id',                 // main table id
            'rate',               // main table amount
            'stage_no',           // history stage
            'orgnist',            // main table organisation
            'group_id'            // history group id
        );
        if (is_array($one) && $one[0] > 0) {
            $ids[] = (int) $row->id;
        }
    }
    return $ids;
}

/* Hold (4) / Recheck (3) : main status + a history row of this user */
function rent_hold_recheck_cond($con, $sessionid, $status)
{
    $s = (int) $status;
    $u = mysqli_real_escape_string($con, $sessionid);
    return " AND x.`check_status` = '$s' AND EXISTS (SELECT 1 FROM `rent_apprvl_stgs` h WHERE h.`rent_req_id` = x.`id` AND h.`check_status` = '$s' AND h.`approved_by` = '$u') ";
}

function rent_hold_recheck_count($con, $sessionid, $status)
{
    $rs  = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM `rent_approval` x WHERE x.`status`='1' " . rent_hold_recheck_cond($con, $sessionid, $status));
    $row = $rs ? mysqli_fetch_assoc($rs) : null;
    return $row ? (int) $row['cnt'] : 0;
}

/*
 * Builds the pieces of the list query from the posted filters.
 * Returns array('select', 'from', 'where', 'order', 'type').
 * Nothing here is taken from the browser as SQL - every value is escaped / whitelisted.
 */
function rent_list_parts($con, $sessionid, $menuid, $p)
{
    $e = function ($v) use ($con) {
        return mysqli_real_escape_string($con, (string) $v);
    };
    $g = function ($k) use ($p) {
        return isset($p[$k]) ? trim((string) $p[$k]) : '';
    };

    $type = $g('rent_type');
    if (!in_array($type, array('pending', 'hold', 'recheck'), true)) {
        $type = 'pending';
    }

    $select = "SELECT x.*, y.`pname`, y.`ptype_org`, z.`spname`, a.`fullname`, o.`organisation`, c.`companynm` ";
    $from   = " FROM `rent_approval` x"
        . " LEFT JOIN `prj_project` y ON x.`prj_id` = y.`id`"
        . " LEFT JOIN `prj_subproject` z ON x.`sub_prj_id` = z.`id`"
        . " LEFT JOIN `mstr_emp` a ON x.`req_no_rt_by` = a.`id`"
        . " LEFT JOIN `prj_organisation` o ON y.`ptype_org` = o.`id`"
        . " LEFT JOIN `prj_creditor` c ON x.`owner_id` = c.`id` ";

    /* ---------- base condition by tab (worked out here, never taken from the browser) ---------- */
    $where = " WHERE x.`status`='1' ";
    if ($type == 'pending') {
        $ids    = rent_pending_ids($con, $menuid);
        $where .= " AND x.`check_status` IN ('0','2') ";
        $where .= $ids ? " AND x.`id` IN (" . implode(',', $ids) . ") " : " AND 1=0 ";
    } else {
        $where .= rent_hold_recheck_cond($con, $sessionid, $type == 'recheck' ? 3 : 4);
    }

    /* ---------- search panel ---------- */
    $dateRe = '/^\d{4}-\d{2}-\d{2}$/';
    $fdt = $g('from_date');
    $tdt = $g('to_date');
    if (preg_match($dateRe, $fdt)) {
        $where .= " AND CAST(x.`created_on` AS date) >= '" . $e($fdt) . "' ";
    }
    if (preg_match($dateRe, $tdt)) {
        $where .= " AND CAST(x.`created_on` AS date) <= '" . $e($tdt) . "' ";
    }

    $eq = array(                       // post key => column
        'org_id'     => 'y.`ptype_org`',
        'req_by'     => 'x.`req_no_rt_by`',
        'prj_id'     => 'x.`prj_id`',
        'sub_prj_id' => 'x.`sub_prj_id`',
        'rent_kind'  => 'x.`rent_type`',
        'purpose'    => 'x.`purpose`',
        'owner_id'   => 'x.`owner_id`',
        'rate'       => 'x.`rate`',
        'mode'       => 'x.`mode`',
    );
    foreach ($eq as $key => $col) {
        $v = $g($key);
        if ($v !== '') {
            $where .= " AND $col = '" . $e($v) . "' ";
        }
    }
    $req_no = $g('req_no');
    if ($req_no !== '') {
        $where .= " AND TRIM(x.`req_no_rt`) = '" . $e($req_no) . "' ";
    }

    $sts = $g('status');
    if ($sts !== '') {
        if ($sts == '2') {
            $where .= " AND x.`check_status` IN ('0','2') ";
        } else {
            $where .= " AND x.`check_status` = '" . $e($sts) . "' ";
        }
    }

    $srch = $g('search');
    if ($srch !== '') {
        $s = $e($srch);
        $s = str_replace(array('%', '_'), array('\\%', '\\_'), $s);
        $where .= " AND (TRIM(x.`req_no_rt`) LIKE '%$s%'"
            . " OR DATE_FORMAT(x.`created_on`, '%d-%m-%Y %H:%i:%s') LIKE '%$s%'"
            . " OR a.`fullname` LIKE '%$s%'"
            . " OR y.`pname` LIKE '%$s%'"
            . " OR z.`spname` LIKE '%$s%'"
            . " OR o.`organisation` LIKE '%$s%'"
            . " OR c.`companynm` LIKE '%$s%'"
            . " OR x.`owner_name` LIKE '%$s%'"
            . " OR x.`rent_type` LIKE '%$s%'"
            . " OR x.`purpose` LIKE '%$s%'"
            . " OR x.`mode` LIKE '%$s%'"
            . " OR x.`rate` LIKE '%$s%'";
        if (ctype_digit($srch)) {
            $where .= " OR x.`check_status` = '" . $e($srch) . "'";
        }
        $where .= ") ";
    }

    /* ---------- sorting (column heading click) ---------- */
    $sortMap = array(
        'th_sl_no'          => 'x.`id`',
        'th_org'            => 'o.`organisation`',
        'th_req_no'         => 'x.`req_no_rt`',
        'th_cdate'          => 'x.`created_on`',
        'th_req_by'         => 'a.`fullname`',
        'th_project'        => 'y.`pname`',
        'th_sub_project'    => 'z.`spname`',
        'th_type'           => 'x.`rent_type`',
        'th_purpose'        => 'x.`purpose`',
        'th_owner'          => 'c.`companynm`',
        'th_rate'           => 'x.`rate`',
        'th_mode'           => 'x.`mode`',
        'th_status'         => 'x.`check_status`',
        'th_status_details' => 'x.`id`',
        'th_stage_remark'   => 'x.`stage_no`',
    );
    $sf = $g('sort_field');
    $sd = (strtolower($g('sort_dir')) == 'asc') ? 'ASC' : 'DESC';
    $order = isset($sortMap[$sf]) ? " ORDER BY " . $sortMap[$sf] . " $sd, x.`id` DESC " : " ORDER BY x.`id` DESC ";

    return array(
        'select' => $select,
        'from'   => $from,
        'where'  => $where,
        'order'  => $order,
        'type'   => $type,
    );
}

/* full (unlimited) query - for the excel files */
function rent_list_query($con, $sessionid, $menuid, $p)
{
    $q = rent_list_parts($con, $sessionid, $menuid, $p);
    return preg_replace('/\s+/', ' ', $q['select'] . $q['from'] . $q['where'] . $q['order']);
}
