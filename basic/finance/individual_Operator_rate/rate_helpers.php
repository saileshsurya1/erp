<?php
// 12-11-2026 start by sailesh
/**
 * Shared helpers for Individual Operator Rate month-year (`mm-yyyy`) parsing,
 * formatting, validation, renewal eligibility, status resolution, and SQL filtering.
 */

if (!function_exists('parseMonthYearYm')) {
    /**
     * Normalize a stored or user-supplied month/date value into `YYYY-MM` for
     * comparison and `<input type="month">` prefilling.
     *
     * Accepts `MM-YYYY`, `MM/YYYY`, `YYYY-MM`, `YYYY/MM`, `YYYY-MM-DD`, and
     * `YYYY-MM-DD HH:MM:SS`. Returns `''` for empty, zero, or invalid values.
     */
    function parseMonthYearYm($val)
    {
        if ($val === null) {
            return '';
        }
        $val = trim((string) $val);
        if (
            $val === '' ||
            $val === '00-00' ||
            $val === '00/00' ||
            $val === '0000-00' ||
            $val === '0000-00-00' ||
            $val === '0000-00-00 00:00:00'
        ) {
            return '';
        }

        if (preg_match('/^(0[1-9]|1[0-2])[-\/](\d{4})$/', $val, $m)) {
            if ($m[2] === '0000') {
                return '';
            }
            return $m[2] . '-' . $m[1];
        }

        if (preg_match('/^(\d{4})[-\/](0[1-9]|1[0-2])(?:[-\/]\d{2}(?:\s+.*)?)?$/', $val, $m)) {
            if ($m[1] === '0000') {
                return '';
            }
            return $m[1] . '-' . $m[2];
        }

        return '';
    }
}

if (!function_exists('formatMonthYearDisplay')) {
    /**
     * Format a stored date/month string as `mm-yyyy`, returning `$fallback` if empty or invalid.
     */
    function formatMonthYearDisplay($val, $fallback = 'N/A')
    {
        $ym = parseMonthYearYm($val);
        if ($ym === '') {
            return $fallback;
        }
        return substr($ym, 5, 2) . '-' . substr($ym, 0, 4);
    }
}

if (!function_exists('convertPostToMonthYear')) {
    /**
     * Convert an HTML `<input type="month">` (`YYYY-MM`) or `mm-yyyy` value into
     * `mm-yyyy` for varchar database storage. Returns `''` if invalid.
     */
    function convertPostToMonthYear($val)
    {
        $ym = parseMonthYearYm($val);
        if ($ym === '') {
            return '';
        }
        return substr($ym, 5, 2) . '-' . substr($ym, 0, 4);
    }
}

if (!function_exists('parseRateBoundaryTimestamp')) {
    /**
     * Convert a stored rate boundary (`mm-yyyy`, `yyyy-mm`, or `yyyy-mm-dd`)
     * into a UNIX timestamp covering month start (`$isEnd = false`) or month end (`$isEnd = true`).
     *
     * @return int|false
     */
    function parseRateBoundaryTimestamp($val, $isEnd = false)
    {
        $val = trim((string) $val);
        if (preg_match('/^\d{4}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$/', $val) && strpos($val, '0000') !== 0) {
            return strtotime($val . ($isEnd ? ' 23:59:59' : ' 00:00:00'));
        }
        $ym = parseMonthYearYm($val);
        if ($ym === '') {
            return false;
        }
        if ($isEnd) {
            return strtotime(date('Y-m-t 23:59:59', strtotime($ym . '-01')));
        }
        return strtotime($ym . '-01 00:00:00');
    }
}

if (!function_exists('canShowRenewButton')) {
    /**
     * Determine whether the Renew button should be visible for an approved record
     * whose To Month is strictly after the current month (`mm-yyyy`).
     */
    function canShowRenewButton($stat, $createdBy, $sessionId, $isRenew, $toDate)
    {
        // echo "stat: $stat, createdBy: $createdBy, sessionId: $sessionId, isRenew: $isRenew, toDate: $toDate\n";
        $toYm = parseMonthYearYm($toDate);
        if ($toYm === '') {
            return false;
        }
        return (string) $stat === '1'
            && (string) $createdBy === (string) $sessionId
            && (string) $isRenew === '1'
            && $toYm < date('Y-m');
    }
}

if (!function_exists('sqlMonthYearToYmExpr')) {
    /**
     * Build a MySQL expression that normalizes a `mm-yyyy` VARCHAR (or legacy `DATE`)
     * column into comparable `'YYYY-MM'` format without failing in strict SQL mode.
     */
    function sqlMonthYearToYmExpr($col)
    {
        return "(CASE "
            . "WHEN $col IS NULL OR TRIM(CAST($col AS CHAR)) IN ('', '00-00', '00/00', '0000-00', '0000-00-00') THEN '' "
            . "WHEN TRIM(CAST($col AS CHAR)) REGEXP '^(0[1-9]|1[0-2])-[0-9]{4}$' THEN CONCAT(RIGHT(TRIM(CAST($col AS CHAR)), 4), '-', LEFT(TRIM(CAST($col AS CHAR)), 2)) "
            . "WHEN TRIM(CAST($col AS CHAR)) REGEXP '^(0[1-9]|1[0-2])/[0-9]{4}$' THEN CONCAT(RIGHT(TRIM(CAST($col AS CHAR)), 4), '-', LEFT(TRIM(CAST($col AS CHAR)), 2)) "
            . "WHEN TRIM(CAST($col AS CHAR)) REGEXP '^[0-9]{4}-(0[1-9]|1[0-2])' THEN LEFT(TRIM(CAST($col AS CHAR)), 7) "
            . "ELSE '' END)";
    }
}

if (!function_exists('parseSearchFilterMonthOrDate')) {
    /**
     * Parse user filter/search input in `MM-YYYY`, `MM/YYYY`, `YYYY-MM`, `YYYY/MM`,
     * `DD-MM-YYYY`, `DD/MM/YYYY`, `YYYY-MM-DD`, or `YYYY/MM/DD` format.
     *
     * @return array{ym: string, ymd: string}
     */
    function parseSearchFilterMonthOrDate($raw)
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return ['ym' => '', 'ymd' => ''];
        }

        if (preg_match('/^(0[1-9]|1[0-2])[-\/](\d{4})$/', $raw, $m) && $m[2] !== '0000') {
            return ['ym' => $m[2] . '-' . $m[1], 'ymd' => ''];
        }
        if (preg_match('/^(\d{4})[-\/](0[1-9]|1[0-2])$/', $raw, $m) && $m[1] !== '0000') {
            return ['ym' => $m[1] . '-' . $m[2], 'ymd' => ''];
        }
        if (preg_match('/^(0[1-9]|[12]\d|3[01])[-\/](0[1-9]|1[0-2])[-\/](\d{4})$/', $raw, $m) && $m[3] !== '0000') {
            return ['ym' => $m[3] . '-' . $m[2], 'ymd' => $m[3] . '-' . $m[2] . '-' . $m[1]];
        }
        if (preg_match('/^(\d{4})[-\/](0[1-9]|1[0-2])[-\/](0[1-9]|[12]\d|3[01])$/', $raw, $m) && $m[1] !== '0000') {
            return ['ym' => $m[1] . '-' . $m[2], 'ymd' => $m[1] . '-' . $m[2] . '-' . $m[3]];
        }

        return ['ym' => '', 'ymd' => ''];
    }
}

if (!function_exists('buildOperatorRateRangeSql')) {
    /**
     * Build SQL condition for From/To month filter (`mm-yyyy`) matching `created_on`,
     * `fromdate`, or `todate`.
     */
    function buildOperatorRateRangeSql($con, $fromDateRaw, $toDateRaw)
    {
        $fromParsed = parseSearchFilterMonthOrDate($fromDateRaw);
        $toParsed   = parseSearchFilterMonthOrDate($toDateRaw);
        $fromYm     = mysqli_real_escape_string($con, $fromParsed['ym']);
        $toYm       = mysqli_real_escape_string($con, $toParsed['ym']);

        $fromExpr = sqlMonthYearToYmExpr('a.`fromdate`');
        $toExpr   = sqlMonthYearToYmExpr('a.`todate`');

        if ($fromYm !== '' && $toYm !== '') {
            return " AND (DATE_FORMAT(a.created_on, '%Y-%m') BETWEEN '$fromYm' AND '$toYm' "
                . "OR ($fromExpr != '' AND $fromExpr BETWEEN '$fromYm' AND '$toYm') "
                . "OR ($toExpr != '' AND $toExpr BETWEEN '$fromYm' AND '$toYm')) ";
        }
        if ($fromYm !== '') {
            return " AND (DATE_FORMAT(a.created_on, '%Y-%m') >= '$fromYm' "
                . "OR ($fromExpr != '' AND $fromExpr >= '$fromYm')) ";
        }
        if ($toYm !== '') {
            return " AND (DATE_FORMAT(a.created_on, '%Y-%m') <= '$toYm' "
                . "OR ($toExpr != '' AND $toExpr <= '$toYm')) ";
        }
        return '';
    }
}

if (!function_exists('buildOperatorRateSearchSql')) {
    /**
     * Build SQL condition for global search input supporting `mm-yyyy`, full dates,
     * and text fields. `$textColumns` lists SQL column expressions to LIKE-match.
     */
    function buildOperatorRateSearchSql($con, $searchRaw, array $textColumns = [])
    {
        $searchRaw = trim((string) $searchRaw);
        if ($searchRaw === '') {
            return '';
        }

        $parsed = parseSearchFilterMonthOrDate($searchRaw);
        $fromExpr = sqlMonthYearToYmExpr('a.`fromdate`');
        $toExpr   = sqlMonthYearToYmExpr('a.`todate`');

        if ($parsed['ymd'] !== '') {
            $ymd = mysqli_real_escape_string($con, $parsed['ymd']);
            $ym  = mysqli_real_escape_string($con, $parsed['ym']);
            return " AND (DATE(a.created_on) = '$ymd' OR $fromExpr = '$ym' OR $toExpr = '$ym') ";
        }
        if ($parsed['ym'] !== '') {
            $ym = mysqli_real_escape_string($con, $parsed['ym']);
            return " AND (DATE_FORMAT(a.created_on, '%Y-%m') = '$ym' OR $fromExpr = '$ym' OR $toExpr = '$ym') ";
        }

        $escaped = mysqli_real_escape_string($con, $searchRaw);
        if (empty($textColumns)) {
            $textColumns = [
                'b.`organisation`',
                'i.fullname',
                "DATE_FORMAT(a.created_on, '%d-%m-%Y')",
                "DATE_FORMAT(a.created_on, '%m-%Y')",
                'CAST(a.`fromdate` AS CHAR)',
                'CAST(a.`todate` AS CHAR)',
                'a.optrrate',
                'c.pname',
                'd.spname',
                'e.distname',
                'f.blockname',
                'j.gpname',
                'g.operatorname',
                'h.sname',
            ];
        }

        $parts = [];
        foreach ($textColumns as $colExpr) {
            $parts[] = "$colExpr LIKE '%$escaped%'";
        }
        return ' AND (' . implode(' OR ', $parts) . ') ';
    }
}

if (!function_exists('getOperatorRateStatusAndDetails')) {
    /**
     * Compute human-readable approval status and detailed pending/completed workflow status
     * matching `get_listing_data.php`.
     *
     * @return array{0: string, 1: string} [status, statusDetails]
     */
    function getOperatorRateStatusAndDetails(
        $con,
        $menuid,
        $refid,
        $stat,
        $stageNo,
        $projectId,
        $subprojId,
        $deptid,
        $requestAmount,
        $empid,
        $orgnId,
        $isPendingTab = false
    ) {
        $table              = 'fin_individual_operator_rate_approval_details';
        $fieldname          = 'rate_req_id';
        $remarkCol          = 'remark';
        $getfieldId         = 'approvedby';
        $statuscol          = 'approvalstatus';
        $tblid              = 'id';
        $stageNm            = 'stage_no';
        $groupIdNm          = 'group_id';
        $mainTableNm        = 'fin_individual_operator_rate';
        $mainTableStatNm    = 'aprvstatus';
        $mainTableStgNm     = 'aprvl_stage_no';

        $refidEsc = mysqli_real_escape_string($con, (string) $refid);
        $groupId = 0;
        $grpSql = mysqli_query(
            $con,
            "SELECT `group_id` FROM `$table` WHERE `$fieldname` = '$refidEsc' ORDER BY `id` DESC LIMIT 1"
        );
        if ($grpSql && mysqli_num_rows($grpSql) > 0) {
            $grpObj = mysqli_fetch_object($grpSql);
            $groupId = (isset($grpObj->group_id) && $grpObj->group_id !== '') ? $grpObj->group_id : 0;
        }

        if ((string) $stat === '0') {
            $status = 'Request Raised';
        } else {
            $status = getstatus($con, $table, $fieldname, $refid, $remarkCol, $statuscol);
        }

        if ($isPendingTab || (string) $stat === '0' || (string) $stat === '2') {
            $statusdetail = payliststatuswith(
                $con,
                $menuid,
                $stageNo,
                $stat,
                $projectId,
                $subprojId,
                $deptid,
                $requestAmount,
                $empid,
                $table,
                $fieldname,
                $getfieldId,
                $statuscol,
                $tblid,
                $refid,
                $stageNm,
                $orgnId,
                $groupIdNm,
                $groupId,
                $mainTableNm,
                $mainTableStatNm,
                $mainTableStgNm
            );
        } else {
            $statusdetail = statuswithother($con, $table, $fieldname, $refid, $stat, $getfieldId, $statuscol);
        }

        $statusClean = trim(strip_tags((string) $status));
        $detailClean = trim(html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />'], ' ', (string) $statusdetail)), ENT_QUOTES, 'UTF-8'));
        $detailClean = preg_replace('/\s+/', ' ', $detailClean);

        return [
            $statusClean !== '' ? $statusClean : 'N/A',
            $detailClean !== '' ? $detailClean : 'N/A',
        ];
    }
}
// 12-11-2026 end by sailesh
