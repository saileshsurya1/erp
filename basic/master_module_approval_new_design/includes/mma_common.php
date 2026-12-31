<?php
/**
 * Shared Core PHP Helper Library for Master Module Approval v2
 * Zero external dependencies. PHP 7.4 - 8.2+ compatible.
 */

if (defined('MMA_COMMON_LOADED')) {
    return;
}
define('MMA_COMMON_LOADED', true);

// Handle MySQLi errors manually so internal SQL details never leak to users
mysqli_report(MYSQLI_REPORT_OFF);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Require logged-in Admin user using an absolute redirect path.
 */
function mma_require_admin()
{
    if (isset($_SESSION['ERP_SESS_USERTYPE']) && (string)$_SESSION['ERP_SESS_USERTYPE'] !== '1') {
        $siteUrl = defined('SITE_URL') ? SITE_URL : '/erp';
        if (!headers_sent()) {
            header('Location: ' . $siteUrl . '/basic/accessdenied.php');
        } else {
            echo '<script>window.location.href=' . json_encode($siteUrl . '/basic/accessdenied.php') . ';</script>';
        }
        exit();
    }
}

/**
 * Return current session employee ID as integer.
 */
function mma_current_user_id()
{
    return isset($_SESSION['ERP_SESS_ID']) ? (int)$_SESSION['ERP_SESS_ID'] : 0;
}

/**
 * Escape HTML output safely (XSS protection).
 */
function mma_e($value)
{
    if ($value instanceof DateTimeInterface) {
        $value = $value->format('Y-m-d');
    } elseif (is_array($value) || is_object($value)) {
        $value = '';
    }
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Escape string safely for CSV/Excel (prevents CSV formula injection).
 */
function mma_csv_safe($value)
{
    $str = (string)($value ?? '');
    if ($str !== '' && in_array($str[0], array('=', '+', '-', '@', "\t", "\r"), true)) {
        return "'" . $str;
    }
    return $str;
}

/**
 * Get/generate per-session CSRF token.
 */
function mma_csrf_token()
{
    if (empty($_SESSION['mma_csrf_token']) || !is_string($_SESSION['mma_csrf_token'])) {
        $_SESSION['mma_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['mma_csrf_token'];
}

/**
 * Return hidden CSRF input element.
 */
function mma_csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . mma_e(mma_csrf_token()) . '">';
}

/**
 * Validate submitted CSRF token using constant-time comparison.
 */
function mma_verify_csrf($token = null)
{
    if ($token === null) {
        if (isset($_POST['csrf_token'])) {
            $token = (string)$_POST['csrf_token'];
        } elseif (isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            $token = (string)$_SERVER['HTTP_X_CSRF_TOKEN'];
        } else {
            $token = '';
        }
    }
    $sessionToken = isset($_SESSION['mma_csrf_token']) ? (string)$_SESSION['mma_csrf_token'] : '';
    if ($sessionToken === '' || $token === '') {
        return false;
    }
    return hash_equals($sessionToken, (string)$token);
}

/**
 * Require valid POST + CSRF token for AJAX endpoints.
 */
function mma_require_post_csrf_json()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        mma_json_response(array('ok' => false, 'error' => 'Invalid request method.'), 405);
    }
    if (!mma_verify_csrf()) {
        mma_json_response(array('ok' => false, 'error' => 'Security token expired. Please refresh the page and try again.'), 403);
    }
}

/**
 * Send clean JSON response and exit.
 */
function mma_json_response($payload, $statusCode = 200)
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    http_response_code((int)$statusCode);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit();
}

/**
 * Set a one-time flash message in session.
 */
function mma_set_flash($type, $message)
{
    $_SESSION['mma_flash'] = array(
        'type'    => $type,
        'message' => $message,
    );
}

/**
 * Retrieve and clear the current flash message.
 */
function mma_get_flash()
{
    if (empty($_SESSION['mma_flash']) || !is_array($_SESSION['mma_flash'])) {
        return null;
    }
    $flash = $_SESSION['mma_flash'];
    unset($_SESSION['mma_flash']);
    return $flash;
}

/**
 * Render flash alert banner HTML if present.
 */
function mma_render_flash()
{
    $flash = mma_get_flash();
    if (!$flash) {
        return '';
    }
    $allowed = array('success', 'error', 'warning', 'info');
    $type = in_array($flash['type'], $allowed, true) ? $flash['type'] : 'info';
    $label = ucfirst($type);
    return '<div class="mma-alert mma-alert-' . mma_e($type) . '" role="alert" data-auto-dismiss="1">'
         . '<span class="mma-alert-badge">' . mma_e($label) . '</span>'
         . '<span class="mma-alert-text">' . mma_e($flash['message']) . '</span>'
         . '<button type="button" class="mma-alert-close" aria-label="Close">&times;</button>'
         . '</div>';
}

/**
 * Safe redirect helper.
 */
function mma_redirect($url)
{
    if (!headers_sent()) {
        header('Location: ' . $url);
    } else {
        echo '<script>window.location.href=' . json_encode($url) . ';</script>';
    }
    exit();
}

/**
 * Log internal error message without exposing details to the user.
 */
function mma_log_error($context, $detail)
{
    error_log('[MasterModuleApproval2] ' . $context . ': ' . $detail);
}

/**
 * Read a GET/POST/REQUEST parameter trimmed as string.
 */
function mma_param($key, $default = '', $source = 'REQUEST')
{
    if ($source === 'GET') {
        $arr = $_GET;
    } elseif ($source === 'POST') {
        $arr = $_POST;
    } else {
        $arr = $_REQUEST;
    }
    if (!isset($arr[$key]) || is_array($arr[$key])) {
        return $default;
    }
    return trim((string)$arr[$key]);
}

/**
 * Read positive integer ID from request source.
 */
function mma_int_param($key, $default = 0, $source = 'REQUEST')
{
    $val = mma_param($key, '', $source);
    if ($val === '' || !ctype_digit($val)) {
        return (int)$default;
    }
    return (int)$val;
}

/**
 * Validate YYYY-MM-DD date string strictly.
 */
function mma_valid_date($date)
{
    if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false;
    }
    $parts = explode('-', $date);
    return checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0]);
}

/**
 * Validate date range filter inputs and return normalized array.
 */
function mma_validate_date_range($date1, $date2)
{
    $errors = array();
    $d1 = trim((string)$date1);
    $d2 = trim((string)$date2);

    if ($d1 !== '' && !mma_valid_date($d1)) {
        $errors[] = 'From Date must be a valid date (YYYY-MM-DD).';
        $d1 = '';
    }
    if ($d2 !== '' && !mma_valid_date($d2)) {
        $errors[] = 'To Date must be a valid date (YYYY-MM-DD).';
        $d2 = '';
    }
    if ($d1 !== '' && $d2 !== '' && $d1 > $d2) {
        $errors[] = 'From Date cannot be later than To Date.';
        $d1 = '';
        $d2 = '';
    }
    return array('date1' => $d1, 'date2' => $d2, 'errors' => $errors);
}

/**
 * Validate text input length and allowed characters.
 */
function mma_validate_text($value, $label, $required = true, $minLen = 1, $maxLen = 255)
{
    $clean = trim((string)$value);
    if ($required && $clean === '') {
        return $label . ' is required.';
    }
    if ($clean !== '' && mma_strlen($clean) < $minLen) {
        return $label . ' must be at least ' . $minLen . ' character(s).';
    }
    if (mma_strlen($clean) > $maxLen) {
        return $label . ' cannot exceed ' . $maxLen . ' characters.';
    }
    return '';
}

function mma_strlen($str)
{
    return function_exists('mb_strlen') ? mb_strlen($str, 'UTF-8') : strlen($str);
}

/**
 * Execute a prepared SELECT query and return array of associative rows.
 */
function mma_db_all($con, $sql, $types = '', $params = array())
{
    $stmt = mysqli_prepare($con, $sql);
    if (!$stmt) {
        mma_log_error('Prepare failed', mysqli_error($con) . ' | SQL: ' . $sql);
        return false;
    }
    if ($types !== '' && !empty($params)) {
        $bind = array($stmt, $types);
        foreach ($params as $k => $v) {
            $bind[] = &$params[$k];
        }
        call_user_func_array('mysqli_stmt_bind_param', $bind);
    }
    if (!mysqli_stmt_execute($stmt)) {
        mma_log_error('Execute failed', mysqli_stmt_error($stmt) . ' | SQL: ' . $sql);
        mysqli_stmt_close($stmt);
        return false;
    }
    $result = mysqli_stmt_get_result($stmt);
    $rows = array();
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        mysqli_free_result($result);
    }
    mysqli_stmt_close($stmt);
    return $rows;
}

/**
 * Execute a prepared SELECT query and return a single associative row or null.
 */
function mma_db_one($con, $sql, $types = '', $params = array())
{
    $rows = mma_db_all($con, $sql, $types, $params);
    if ($rows === false) {
        return false;
    }
    return isset($rows[0]) ? $rows[0] : null;
}

/**
 * Execute a prepared SELECT query returning single scalar value.
 */
function mma_db_scalar($con, $sql, $types = '', $params = array(), $default = 0)
{
    $row = mma_db_one($con, $sql, $types, $params);
    if ($row === false || $row === null) {
        return $default;
    }
    $vals = array_values($row);
    return isset($vals[0]) ? $vals[0] : $default;
}

/**
 * Execute a prepared INSERT/UPDATE/DELETE query.
 * Returns array('ok' => bool, 'affected' => int, 'insert_id' => int).
 */
function mma_db_exec($con, $sql, $types = '', $params = array())
{
    $stmt = mysqli_prepare($con, $sql);
    if (!$stmt) {
        mma_log_error('Exec prepare failed', mysqli_error($con) . ' | SQL: ' . $sql);
        return array('ok' => false, 'affected' => 0, 'insert_id' => 0);
    }
    if ($types !== '' && !empty($params)) {
        $bind = array($stmt, $types);
        foreach ($params as $k => $v) {
            $bind[] = &$params[$k];
        }
        call_user_func_array('mysqli_stmt_bind_param', $bind);
    }
    $ok = mysqli_stmt_execute($stmt);
    if (!$ok) {
        mma_log_error('Exec execute failed', mysqli_stmt_error($stmt) . ' | SQL: ' . $sql);
    }
    $affected = mysqli_stmt_affected_rows($stmt);
    $insertId = (int)mysqli_insert_id($con);
    mysqli_stmt_close($stmt);
    return array('ok' => $ok, 'affected' => $affected, 'insert_id' => $insertId);
}

/**
 * Safe activity logger using prepared statements (falls back gracefully if table unavailable).
 */
function mma_log_activity($con, $subSubModule, $moduleDtls, $statusDetails)
{
    $ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '';
    $userId = mma_current_user_id();
    $now = date('Y-m-d H:i:s');
    $sql = "INSERT INTO tbl_all_activity
            (emp_id, module, sub_module, sub_sub_module, sub_sub_module2, module_details, status_details, ip_address, status, created_on)
            VALUES (?, 'Master Data', 'Module Approval', ?, '', ?, ?, ?, '1', ?)";
    $res = mma_db_exec($con, $sql, 'isssss', array($userId, $subSubModule, $moduleDtls, $statusDetails, $ip, $now));
    if (!$res['ok']) {
        mma_log_error('Activity log skipped', $subSubModule . ' / ' . $statusDetails);
    }
}

/**
 * Allowed per-page sizes for pagination.
 */
function mma_per_page($value = null)
{
    $allowed = array(10, 25, 50, 100, 200, 5000);
    if ($value === null) {
        $raw = mma_param('limit', '', 'REQUEST');
        $val = ctype_digit($raw) ? (int)$raw : (isset($_SESSION['mma_max_row']) ? (int)$_SESSION['mma_max_row'] : 10);
    } else {
        $val = (int)$value;
    }
    if (!in_array($val, $allowed, true)) {
        $val = 10;
    }
    $_SESSION['mma_max_row'] = $val;
    return $val;
}

/**
 * Normalize current page number and compute offset.
 */
function mma_pagination_meta($totalRows, $page, $limit)
{
    $totalRows = max(0, (int)$totalRows);
    $limit = max(1, (int)$limit);
    $totalPages = max(1, (int)ceil($totalRows / $limit));
    $page = max(1, min((int)$page, $totalPages));
    $offset = ($page - 1) * $limit;
    $from = $totalRows > 0 ? $offset + 1 : 0;
    $to = $totalRows > 0 ? min($totalRows, $offset + $limit) : 0;
    return array(
        'total_rows'  => $totalRows,
        'limit'       => $limit,
        'page'        => $page,
        'total_pages' => $totalPages,
        'offset'      => $offset,
        'from'        => $from,
        'to'          => $to,
    );
}

/**
 * Build URL query string preserving filters with overrides.
 */
function mma_build_query_url($basePage, $params, $overrides = array())
{
    $merged = array_merge($params, $overrides);
    $clean = array();
    foreach ($merged as $k => $v) {
        if ($v !== '' && $v !== null) {
            $clean[$k] = $v;
        }
    }
    $qs = http_build_query($clean);
    return $basePage . ($qs !== '' ? '?' . $qs : '');
}

/**
 * Render clean pagination HTML (works for both standard GET links and JS callbacks).
 */
function mma_render_pagination($meta, $basePage = '', $params = array(), $jsCallback = '')
{
    $page = (int)$meta['page'];
    $totalPages = max(1, (int)$meta['total_pages']);
    $totalRows = (int)$meta['total_rows'];
    $from = $totalRows > 0 ? (int)$meta['from'] : 0;
    $to = $totalRows > 0 ? (int)$meta['to'] : 0;

    $info = 'Showing ' . $from . ' to ' . $to . ' of ' . $totalRows . ' entries';

    $makeLi = function ($targetPage, $label, $isActive = false, $disabled = false) use ($basePage, $params, $jsCallback) {
        if ($isActive) {
            return '<li class="page-item active"><a class="page-link" href="#" data-page="' . (int)$targetPage . '">' . $label . ' <span class="sr-only">(current)</span></a></li>';
        }
        if ($disabled) {
            return '<li class="page-item disabled"><a class="page-link" href="javascript:void(0)" tabindex="-1">' . $label . '</a></li>';
        }
        if ($jsCallback !== '') {
            return '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . (int)$targetPage . '" onclick="' . mma_e($jsCallback . '(' . (int)$targetPage . ')') . '">' . $label . '</a></li>';
        }
        $href = mma_build_query_url($basePage, $params, array('page' => (int)$targetPage));
        return '<li class="page-item"><a class="page-link" href="' . mma_e($href) . '" data-page_number="' . (int)$targetPage . '">' . $label . '</a></li>';
    };

    // Exact $range = 2 pagination window matching All_individual_Operator_rate / get_listing_data.php
    $range = 2;
    $pageArray = array();
    if ($totalPages > ($range * 2 + 1)) {
        if ($page <= $range + 1) {
            for ($c = 1; $c <= ($range * 2); $c++) {
                $pageArray[] = $c;
            }
            $pageArray[] = '...';
            $pageArray[] = $totalPages;
        } elseif ($page >= $totalPages - $range) {
            $pageArray[] = 1;
            $pageArray[] = '...';
            $start = max(1, $totalPages - ($range * 2) + 1);
            for ($c = $start; $c <= $totalPages; $c++) {
                $pageArray[] = $c;
            }
        } else {
            $pageArray[] = 1;
            $pageArray[] = '...';
            for ($c = $page - $range; $c <= $page + $range; $c++) {
                $pageArray[] = $c;
            }
            $pageArray[] = '...';
            $pageArray[] = $totalPages;
        }
    } else {
        for ($c = 1; $c <= $totalPages; $c++) {
            $pageArray[] = $c;
        }
    }

    $html = '<div class="row mma-rows-count" id="rows_count">';
    $html .= '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mma-rows-info">' . $info . '</div>';
    $html .= '<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">';
    if ($totalRows > 0) {
        $html .= '<div class="pagination-container"><nav aria-label="Page navigation"><ul class="pagination">';
        $html .= $makeLi(1, 'First', false, $page <= 1);
        $html .= $makeLi($page - 1, 'Previous', false, $page <= 1);
        foreach ($pageArray as $p) {
            if ($p === '...') {
                $html .= '<li class="page-item disabled"><a class="page-link" href="javascript:void(0)">...</a></li>';
            } else {
                $html .= $makeLi($p, (string)$p, ($p === $page), false);
            }
        }
        $html .= $makeLi($page + 1, 'Next', false, $page >= $totalPages);
        $html .= $makeLi($totalPages, 'Last', false, $page >= $totalPages);
        $html .= '</ul></nav></div>';
    }
    $html .= '</div></div>';
    return $html;
}

/**
 * Render sortable table column header link.
 */
function mma_sort_th($label, $colKey, $currentSort, $currentDir, $basePage, $params, $extraClass = '')
{
    $isCurrent = ($currentSort === $colKey);
    $nextDir = ($isCurrent && strtoupper($currentDir) === 'ASC') ? 'DESC' : 'ASC';
    $dirCls = $isCurrent ? (strtoupper($currentDir) === 'ASC' ? ' asc' : ' desc') : '';
    $thCls = 'sorting' . $dirCls . ($extraClass !== '' ? ' ' . $extraClass : '');
    $url = mma_build_query_url($basePage, $params, array('sort' => $colKey, 'dir' => $nextDir, 'page' => 1));
    return '<th class="' . mma_e($thCls) . '" data-sort-col="' . mma_e($colKey) . '"><a class="mma-th-link" href="' . mma_e($url) . '">' . mma_e($label) . '</a></th>';
}

/**
 * Validate sort column and direction against a whitelist.
 */
function mma_safe_sort($requestedSort, $requestedDir, $allowedMap, $defaultKey, $defaultDir = 'DESC')
{
    $key = array_key_exists($requestedSort, $allowedMap) ? $requestedSort : $defaultKey;
    $dirUpper = strtoupper((string)$requestedDir);
    if ($dirUpper !== 'ASC' && $dirUpper !== 'DESC') {
        $dirUpper = strtoupper($defaultDir) === 'ASC' ? 'ASC' : 'DESC';
    }
    return array(
        'key' => $key,
        'sql' => $allowedMap[$key],
        'dir' => $dirUpper,
    );
}

/**
 * Format approval matrix position abbreviation to human label.
 */
function mma_position_labels()
{
    return array(
        'BH' => 'Business Unit Head',
        'ZH' => 'Zonal Head',
        'DH' => 'Department Head',
        'VH' => 'Vertical Head',
        'PM' => 'Project Manager',
        'PI' => 'Project Incharge',
        'IN' => 'Individual',
        'RA' => 'Reporting Authority',
        'SM' => 'Segment Manager',
        'FM' => 'Factory Manager',
        'LM' => 'Location Manager',
        'OM' => 'Organisation Manager',
        'JP' => 'Joint Parallel',
        'SP' => 'Sequence Parallel',
        'CP' => 'Common Parallel',
    );
}

function mma_position_label($abbr)
{
    $map = mma_position_labels();
    $code = strtoupper(trim((string)$abbr));
    return isset($map[$code]) ? $map[$code] : ($code !== '' ? $code : 'N/A');
}

/**
 * Format boolean/enum flags used in approval_matrix.
 */
function mma_yes_no_label($val)
{
    if ((string)$val === '1') {
        return 'Yes';
    }
    if ((string)$val === '0') {
        return 'No';
    }
    return 'Not Required';
}

function mma_priority_label($val)
{
    switch ((string)$val) {
        case '1':
            return 'High';
        case '2':
            return 'Medium';
        case '3':
            return 'Low';
        default:
            return 'Not Required';
    }
}

function mma_parallel_label($val)
{
    switch ((string)$val) {
        case '1':
            return 'Parallel';
        case '2':
            return 'Joint Parallel';
        case '3':
            return 'Sequence Parallel';
        case '4':
            return 'Common Parallel';
        default:
            return 'Non Parallel';
    }
}

function mma_stage_ordinal($num)
{
    $n = (int)$num;
    if ($n === 0) {
        return 'Final Stage';
    }
    $suffix = 'th';
    if (!in_array($n % 100, array(11, 12, 13), true)) {
        switch ($n % 10) {
            case 1: $suffix = 'st'; break;
            case 2: $suffix = 'nd'; break;
            case 3: $suffix = 'rd'; break;
        }
    }
    return $n . $suffix . ' Stage';
}

/**
 * Load employee list with department, designation, employee code, and status.
 */
function mma_get_employees_catalog($con)
{
    $sql = "SELECT x.position AS desig, x.employee_id AS emp_code, y.id, y.fullname AS name, d.dept_name, y.status
            FROM hr_employee_service_register x
            INNER JOIN mstr_emp y ON x.emp_name = y.id
            INNER JOIN hr_department d ON x.department_id = d.id
            WHERE x.ref_id = 0
            UNION
            SELECT x.position AS desig, x.employee_id AS emp_code, y.id, y.fullname AS name, d.dept_name, y.status
            FROM hr_employee_service_register x
            INNER JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id
            INNER JOIN hr_department d ON x.department_id = d.id
            WHERE x.ref_id <> 0
            ORDER BY name ASC";
    $rows = mma_db_all($con, $sql);
    if ($rows === false || empty($rows)) {
        $fallback = mma_db_all($con, "SELECT id, fullname AS name, '' AS desig, '' AS emp_code, '' AS dept_name, status FROM mstr_emp ORDER BY fullname ASC");
        return $fallback === false ? array() : $fallback;
    }
    return $rows;
}

/**
 * Build display label for an employee catalog row.
 */
function mma_format_employee_option($row)
{
    $statusText = '';
    $status = isset($row['status']) ? (string)$row['status'] : '';
    if ($status === '1') {
        $statusText = ' (Active)';
    } elseif ($status === '2') {
        $statusText = ' (Blocked)';
    } elseif ($status === '0') {
        $statusText = ' (Resigned/Inactive)';
    }
    $parts = array();
    if (!empty($row['desig'])) {
        $parts[] = $row['desig'];
    }
    if (!empty($row['dept_name'])) {
        $parts[] = $row['dept_name'];
    }
    if (!empty($row['emp_code'])) {
        $parts[] = $row['emp_code'];
    }
    $meta = !empty($parts) ? ' [' . implode(', ', $parts) . ']' : '';
    return trim((string)($row['name'] ?? 'Unknown')) . $meta . $statusText;
}

/**
 * Lookup employee fullname by ID (with per-request static cache).
 */
function mma_get_employee_name($con, $empId)
{
    static $cache = array();
    $id = (int)$empId;
    if ($id <= 0) {
        return 'N/A';
    }
    if (isset($cache[$id])) {
        return $cache[$id];
    }
    $row = mma_db_one($con, "SELECT fullname FROM mstr_emp WHERE id = ? LIMIT 1", 'i', array($id));
    $cache[$id] = ($row && !empty($row['fullname'])) ? $row['fullname'] : 'N/A';
    return $cache[$id];
}

/**
 * Format detailed employee string by ID (with static cache).
 */
function mma_get_employee_detail($con, $empId)
{
    static $cache = array();
    $id = (int)$empId;
    if ($id <= 0) {
        return 'Other';
    }
    if (isset($cache[$id])) {
        return $cache[$id];
    }
    $sql = "SELECT x.position AS desig, x.employee_id AS emp_code, y.fullname AS name, d.dept_name, y.status
            FROM hr_employee_service_register x
            INNER JOIN mstr_emp y ON x.emp_name = y.id
            LEFT JOIN hr_department d ON x.department_id = d.id
            WHERE x.ref_id = 0 AND y.id = ?
            UNION
            SELECT x.position AS desig, x.employee_id AS emp_code, y.fullname AS name, d.dept_name, y.status
            FROM hr_employee_service_register x
            INNER JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id
            LEFT JOIN hr_department d ON x.department_id = d.id
            WHERE x.ref_id <> 0 AND y.id = ?
            LIMIT 1";
    $row = mma_db_one($con, $sql, 'ii', array($id, $id));
    if ($row && !empty($row['name'])) {
        $cache[$id] = mma_format_employee_option($row);
        return $cache[$id];
    }
    $cache[$id] = mma_get_employee_name($con, $id);
    return $cache[$id];
}

/**
 * Render top module quick-navigation bar so users can switch between all 6 updated menus cleanly.
 */
function mma_render_module_nav($activeKey, $prefix = '')
{
    $items = array(
        'zone'     => array('label' => 'Zones',              'href' => $prefix . 'zone_creation.php',                 'color' => '#3e28a7'),
        'unit'     => array('label' => 'Business Units',     'href' => $prefix . 'bsnsunit_creation.php',             'color' => '#28A745'),
        'segment'  => array('label' => 'Segments',           'href' => $prefix . 'segment_creation.php',              'color' => '#17a2b8'),
        'project'  => array('label' => 'Project Assignment', 'href' => $prefix . 'project_assignment.php',            'color' => '#6f42c1'),
        'matrix'   => array('label' => 'Approval Matrix',    'href' => $prefix . 'approval_matrix.php',               'color' => '#DC3545'),
        'position' => array('label' => 'Set Position',       'href' => $prefix . 'setposition_parallel/set_position.php', 'color' => '#d97706'),
    );
    $html = '<div class="mma-opr-nav">';
    foreach ($items as $key => $item) {
        $isActive = ($key === $activeKey);
        $bg = $isActive ? $item['color'] : '#ffffff';
        $fg = $isActive ? '#ffffff' : $item['color'];
        $cls = 'btn btn-sm mma-opr-tabbtn' . ($isActive ? ' active' : '');
        $style = 'border:1px solid ' . $item['color'] . ';background-color:' . $bg . ';color:' . $fg . ';';
        $html .= '<a href="' . mma_e($item['href']) . '" class="' . $cls . '" style="' . mma_e($style) . '">' . mma_e($item['label']) . '</a>';
    }
    $html .= '</div>';
    return $html;
}

/**
 * Render standard limit options matching All_individual_Operator_rate.php.
 */
function mma_limit_options_html($currentLimit)
{
    $opts = array(
        10   => '10',
        25   => '25',
        50   => '50',
        100  => '100',
        200  => '200',
        5000 => 'Show ALL Rows',
    );
    $html = '';
    foreach ($opts as $val => $label) {
        $sel = ((int)$currentLimit === (int)$val) ? ' selected' : '';
        $html .= '<option value="' . (int)$val . '"' . $sel . '>' . mma_e($label) . '</option>';
    }
    return $html;
}

/**
 * Render standard module action icons (pure inline SVG, zero external icon libraries).
 */
function mma_icon($name)
{
    switch ($name) {
        case 'plus':
            return '<svg class="mma-ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 3v10M3 8h10"/></svg>';
        case 'excel':
            return '<svg class="mma-ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 2h7l3 3v9H3z"/><path d="M6 7l4 4M10 7l-4 4"/></svg>';
        case 'pdf':
            return '<svg class="mma-ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 2h7l3 3v9H3z"/><path d="M5.5 11.5v-4h1.6a1.1 1.1 0 110 2.2H5.5"/></svg>';
        case 'search':
            return '<svg class="mma-ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="7" cy="7" r="4.5"/><path d="M10.5 10.5L14 14"/></svg>';
        case 'refresh':
            return '<svg class="mma-ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M13 8a5 5 0 11-1.5-3.5M13 2v3h-3"/></svg>';
        case 'view':
            return '<svg class="mma-ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M1.5 8s2.4-4.5 6.5-4.5S14.5 8 14.5 8s-2.4 4.5-6.5 4.5S1.5 8 1.5 8z"/><circle cx="8" cy="8" r="2"/></svg>';
        case 'edit':
            return '<svg class="mma-ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11.5 2.5l2 2L5 13H3v-2l8.5-8.5z"/></svg>';
        case 'back':
            return '<svg class="mma-ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 3L5 8l5 5"/></svg>';
        default:
            return '';
    }
}

/**
 * Resolve Set Position tab metadata for all 11 tabs cleanly.
 */
function mma_position_tabs()
{
    return array(
        'bsns_head'  => array('abbr' => 'BH', 'label' => 'Business Head',        'entity_label' => 'Business Unit',   'table' => 'module_bsns_unit', 'name_col' => 'unit_name',    'type_val' => 'business_head'),
        'zonal_head' => array('abbr' => 'ZH', 'label' => 'Zonal Head',           'entity_label' => 'Zone',            'table' => 'module_zone',      'name_col' => 'zone_name',    'type_val' => 'zonal_head'),
        'dept_head'  => array('abbr' => 'DH', 'label' => 'Department Head',      'entity_label' => 'Department',      'table' => 'hr_department',    'name_col' => 'dept_name',    'type_val' => 'department_head'),
        'verti_head' => array('abbr' => 'VH', 'label' => 'Vertical Head',        'entity_label' => 'Department',      'table' => 'hr_department',    'name_col' => 'dept_name',    'type_val' => 'vertical_head'),
        'prj_mngr'   => array('abbr' => 'PM', 'label' => 'Project Manager',      'entity_label' => 'Project',         'table' => 'prj_project',      'name_col' => 'pname',        'type_val' => 'project_manager'),
        'prj_ichrg'  => array('abbr' => 'PI', 'label' => 'Project Incharge',     'entity_label' => 'Project',         'table' => 'prj_project',      'name_col' => 'pname',        'type_val' => 'project_incharge'),
        'reprt_auth' => array('abbr' => 'RA', 'label' => 'Reporting Authority',  'entity_label' => 'Department',      'table' => 'hr_department',    'name_col' => 'dept_name',    'type_val' => 'reporting_authority'),
        'seg_mngr'   => array('abbr' => 'SM', 'label' => 'Segment Manager',      'entity_label' => 'Segment',         'table' => 'module_segment',   'name_col' => 'segment_name', 'type_val' => 'segment_manager'),
        'fact_mngr'  => array('abbr' => 'FM', 'label' => 'Factory Manager',      'entity_label' => 'Factory',         'table' => 'crmwtp_factory',   'name_col' => 'factory_name', 'type_val' => 'factory_manager'),
        'loc_mngr'   => array('abbr' => 'LM', 'label' => 'Location Manager',     'entity_label' => 'Location',        'table' => 'hr_location',      'name_col' => 'lname',        'type_val' => 'Location_manager'),
        'om_mngr'    => array('abbr' => 'OM', 'label' => 'Organisation Manager', 'entity_label' => 'Organisation',    'table' => 'prj_organisation', 'name_col' => 'organisation', 'type_val' => 'Organisation_Manager'),
    );
}

/**
 * Find tab key from abbreviation.
 */
function mma_tab_key_by_abbr($abbr)
{
    $tabs = mma_position_tabs();
    foreach ($tabs as $key => $meta) {
        if ($meta['abbr'] === $abbr) {
            return $key;
        }
    }
    return 'bsns_head';
}

/**
 * Resolve entity display name for a position type safely via whitelist.
 */
function mma_lookup_position_entity($con, $abbr, $entityId)
{
    $id = (int)$entityId;
    if ($id <= 0) {
        return 'N/A';
    }
    $tabKey = mma_tab_key_by_abbr($abbr);
    $tabs = mma_position_tabs();
    $meta = $tabs[$tabKey];
    $table = $meta['table'];
    $col = $meta['name_col'];
    $val = mma_db_scalar($con, "SELECT `$col` FROM `$table` WHERE id = ? LIMIT 1", 'i', array($id), '');
    return ($val !== '' && $val !== null) ? (string)$val : 'N/A';
}

/**
 * Resolve menu name by ID with static cache.
 */
function mma_get_menu_name($con, $menuId)
{
    static $cache = array();
    $id = (int)$menuId;
    if ($id <= 0) {
        return 'N/A';
    }
    if (isset($cache[$id])) {
        return $cache[$id];
    }
    $val = mma_db_scalar($con, "SELECT menu_nme FROM master_menu WHERE id = ? LIMIT 1", 'i', array($id), '');
    $cache[$id] = ($val !== '' && $val !== null) ? (string)$val : 'N/A';
    return $cache[$id];
}

/**
 * Fetch stage approver text for a matrix detail row (supports IN/BH/etc, JP/CP, SP).
 */
function mma_get_stage_approvers_text($con, $detailRow)
{
    $detailId = isset($detailRow['id']) ? (int)$detailRow['id'] : 0;
    $empType = isset($detailRow['emp_type']) ? (string)$detailRow['emp_type'] : '';
    $isParallel = isset($detailRow['is_parallel']) ? (int)$detailRow['is_parallel'] : 0;

    if ($detailId <= 0) {
        return '----';
    }

    if ($isParallel === 2 || $isParallel === 4 || $empType === 'JP' || $empType === 'CP') {
        $rows = mma_db_all($con, "SELECT abbr_type, emp_id FROM module_approval_matrix_jp_details WHERE parent_id = ? AND status = '1' ORDER BY id ASC", 'i', array($detailId));
        if (!$rows) {
            return '----';
        }
        $parts = array();
        foreach ($rows as $r) {
            if ($r['abbr_type'] !== '' && $r['abbr_type'] !== 'IN') {
                $parts[] = mma_position_label($r['abbr_type']);
            }
            if ((int)$r['emp_id'] > 0) {
                $parts[] = mma_get_employee_name($con, (int)$r['emp_id']);
            }
        }
        $parts = array_values(array_unique($parts));
        return !empty($parts) ? implode(', ', $parts) : '----';
    }

    if ($isParallel === 3 || $empType === 'SP') {
        $rows = mma_db_all($con, "SELECT group_id, abbr_type, emp_id FROM module_approval_matrix_sp_details WHERE parent_id = ? AND status = '1' ORDER BY group_id ASC, id ASC", 'i', array($detailId));
        if (!$rows) {
            return '----';
        }
        $groups = array();
        foreach ($rows as $r) {
            $gid = ($r['group_id'] !== '' && $r['group_id'] !== null) ? (string)$r['group_id'] : '1';
            if (!isset($groups[$gid])) {
                $groups[$gid] = array();
            }
            if ($r['abbr_type'] !== '' && $r['abbr_type'] !== 'IN') {
                $groups[$gid][] = mma_position_label($r['abbr_type']);
            }
            if ((int)$r['emp_id'] > 0) {
                $groups[$gid][] = mma_get_employee_name($con, (int)$r['emp_id']);
            }
        }
        $out = array();
        foreach ($groups as $gid => $names) {
            $names = array_values(array_unique($names));
            $out[] = 'Group ' . $gid . ': ' . (!empty($names) ? implode(', ', $names) : '----');
        }
        return implode(' | ', $out);
    }

    // Standard Non-Parallel / Parallel
    if ($empType === 'IN') {
        $rows = mma_db_all($con, "SELECT emp_id FROM module_approval_employee_details WHERE parent_id = ? AND status = '1' ORDER BY id ASC", 'i', array($detailId));
        if ($rows) {
            $names = array();
            foreach ($rows as $r) {
                if ((int)$r['emp_id'] > 0) {
                    $names[] = mma_get_employee_name($con, (int)$r['emp_id']);
                }
            }
            if (!empty($names)) {
                return implode(', ', array_unique($names));
            }
        }
        if (!empty($detailRow['empid'])) {
            return mma_get_employee_name($con, (int)$detailRow['empid']);
        }
        return '----';
    }

    return mma_position_label($empType);
}
