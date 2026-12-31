<?php
/**
 * Unified REST/JSON API for all functions in Main_Approval_Matrix_Function.php
 *
 * File: basic/Main_Approval_Matrix_Function_API.php
 *
 * Supported Input:
 * - JSON POST body (Content-Type: application/json)
 * - Form POST ($_POST)
 * - Query String ($_GET)
 * - Parameters may be sent flat at the top level OR nested inside a "params" object.
 *
 * Authentication (either one is accepted):
 * 1. Token Auth: `user_id` + `auth` (verified against `mstr_emp.auth_key`).
 *    `auth` may also be supplied via `Authorization: Bearer <auth>` header.
 * 2. Active ERP Session: existing `$_SESSION['ERP_SESS_ID']`.
 *
 * Discovery:
 * - Call with `action: "listActions"` to retrieve all supported actions and parameter signatures.
 */

// -------------------------------------------------------------------------
// Bootstrap & Headers
// -------------------------------------------------------------------------
mysqli_report(MYSQLI_REPORT_OFF);
error_reporting(0);
ini_set('display_errors', '0');

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Max-Age: 3600');
header('Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With');

if (isset($_SERVER['REQUEST_METHOD']) && strtoupper($_SERVER['REQUEST_METHOD']) === 'OPTIONS') {
    http_response_code(200);
    echo json_encode([
        'status'  => '200',
        'success' => true,
        'message' => 'OK'
    ]);
    exit;
}

ob_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/Main_Approval_Matrix_Function.php';

if (!isset($con) || !$con) {
    apiRespond(500, false, '', 'Database connection failed.', null);
}

// -------------------------------------------------------------------------
// Response & Helper Functions
// -------------------------------------------------------------------------
function apiRespond($httpCode, $success, $action, $message, $data = null)
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    http_response_code((int)$httpCode);
    $payload = [
        'status'  => (string)$httpCode,
        'success' => (bool)$success,
        'action'  => (string)$action,
        'message' => (string)$message,
        'data'    => $data
    ];
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function apiReadRequest()
{
    $input = [];

    // 1. GET query params (lowest precedence)
    if (!empty($_GET) && is_array($_GET)) {
        $input = array_merge($input, $_GET);
    }

    // 2. Form POST params
    if (!empty($_POST) && is_array($_POST)) {
        $input = array_merge($input, $_POST);
    }

    // 3. Raw JSON body (highest precedence)
    $rawBody = file_get_contents('php://input');
    if (is_string($rawBody) && trim($rawBody) !== '') {
        $decoded = json_decode($rawBody, true);
        if (is_array($decoded)) {
            $input = array_merge($input, $decoded);
        } elseif (json_last_error() !== JSON_ERROR_NONE) {
            apiRespond(400, false, '', 'Invalid JSON request body: ' . json_last_error_msg(), null);
        }
    }

    return $input;
}

function apiGetBearerToken()
{
    $header = '';
    if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
        $header = $_SERVER['HTTP_AUTHORIZATION'];
    } elseif (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $header = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    } elseif (function_exists('getallheaders')) {
        $headers = getallheaders();
        foreach ($headers as $k => $v) {
            if (strtolower($k) === 'authorization') {
                $header = $v;
                break;
            }
        }
    }

    if (is_string($header) && preg_match('/^\s*Bearer\s+(.+)\s*$/i', $header, $matches)) {
        return trim($matches[1]);
    }
    return '';
}

function apiAuthenticate($con, $input)
{
    $userId = '';
    if (isset($input['user_id']) && $input['user_id'] !== '') {
        $userId = trim((string)$input['user_id']);
    }

    $auth = '';
    if (isset($input['auth']) && $input['auth'] !== '') {
        $auth = trim((string)$input['auth']);
    } else {
        $auth = apiGetBearerToken();
    }

    // Method 1: Token authentication (matches existing ERP API convention)
    if ($userId !== '' && $auth !== '') {
        if (!ctype_digit($userId)) {
            return ['ok' => false, 'code' => 401, 'message' => 'Invalid user_id format.'];
        }
        $uid = (int)$userId;
        $stmt = mysqli_prepare($con, 'SELECT id FROM mstr_emp WHERE id = ? AND auth_key = ? LIMIT 1');
        if (!$stmt) {
            return ['ok' => false, 'code' => 500, 'message' => 'Authentication query failed.'];
        }
        mysqli_stmt_bind_param($stmt, 'is', $uid, $auth);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $matched = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        if ($matched) {
            // Set in-memory ERP session variable for functions that read $_SESSION['ERP_SESS_ID']
            if (!isset($_SESSION) || !is_array($_SESSION)) {
                $_SESSION = [];
            }
            $_SESSION['ERP_SESS_ID'] = (string)$uid;
            return ['ok' => true, 'user_id' => (string)$uid, 'auth_type' => 'token'];
        }
        return ['ok' => false, 'code' => 401, 'message' => 'Credential mismatched.'];
    }

    // Method 2: Existing PHP session authentication (for internal ERP web AJAX calls)
    if (session_status() === PHP_SESSION_NONE && isset($_COOKIE[session_name()])) {
        session_start();
    }
    if (isset($_SESSION['ERP_SESS_ID']) && trim((string)$_SESSION['ERP_SESS_ID']) !== '') {
        $sessId = trim((string)$_SESSION['ERP_SESS_ID']);
        // Release session lock immediately so concurrent API requests do not block
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        return ['ok' => true, 'user_id' => $sessId, 'auth_type' => 'session'];
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }

    return [
        'ok'      => false,
        'code'    => 401,
        'message' => 'Authentication required. Provide user_id and auth (or an active ERP session).'
    ];
}

function apiHasValue($params, $key)
{
    return is_array($params) && array_key_exists($key, $params) && $params[$key] !== null && $params[$key] !== '';
}

function apiParam($params, $key, $default = '', $aliases = [])
{
    if (is_array($params) && array_key_exists($key, $params) && $params[$key] !== null) {
        return $params[$key];
    }
    foreach ($aliases as $alias) {
        if (is_array($params) && array_key_exists($alias, $params) && $params[$alias] !== null) {
            return $params[$alias];
        }
    }
    return $default;
}

function apiRequireParam($params, $key, $action, $aliases = [])
{
    $keys = array_merge([$key], $aliases);
    foreach ($keys as $k) {
        if (apiHasValue($params, $k)) {
            return $params[$k];
        }
    }
    apiRespond(400, false, $action, "Missing required parameter: $key", null);
}

function apiRequireIdentifier($value, $name, $action)
{
    $val = trim((string)$value);
    if ($val === '' || !preg_match('/^[a-zA-Z0-9_]+$/', $val)) {
        apiRespond(400, false, $action, "Invalid SQL identifier for parameter: $name", null);
    }
    return $val;
}

function apiOptionalIdentifier($value, $name, $action)
{
    $val = trim((string)$value);
    if ($val === '') {
        return '';
    }
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $val)) {
        apiRespond(400, false, $action, "Invalid SQL identifier for parameter: $name", null);
    }
    return $val;
}

function apiEsc($con, $value)
{
    if ($value === null || $value === '') {
        return '';
    }
    if (is_bool($value)) {
        return $value ? '1' : '0';
    }
    return mysqli_real_escape_string($con, (string)$value);
}

function apiEscIntOrStr($con, $value, $default = '')
{
    if ($value === null || $value === '') {
        return $default;
    }
    if (is_int($value)) {
        return (string)$value;
    }
    return mysqli_real_escape_string($con, trim((string)$value));
}

function apiToBool($value)
{
    if (is_bool($value)) {
        return $value;
    }
    if (is_int($value) || is_float($value)) {
        return ((int)$value) !== 0;
    }
    $str = strtolower(trim((string)$value));
    return in_array($str, ['1', 'true', 'yes', 'on'], true);
}

function apiBuildSafeWhere($con, $where, $action, $paramName = 'where', $allowEmpty = false)
{
    if (is_array($where)) {
        if (empty($where)) {
            if ($allowEmpty) {
                return '';
            }
            apiRespond(400, false, $action, "Parameter '$paramName' cannot be empty.", null);
        }
        $clauses = [];
        foreach ($where as $col => $val) {
            $safeCol = apiRequireIdentifier($col, "$paramName.$col", $action);
            if ($val === null) {
                $clauses[] = "`$safeCol` IS NULL";
            } else {
                $safeVal = mysqli_real_escape_string($con, (string)$val);
                $clauses[] = "`$safeCol` = '$safeVal'";
            }
        }
        return implode(' AND ', $clauses);
    }

    $str = trim((string)$where);
    if ($str === '') {
        if ($allowEmpty) {
            return '';
        }
        apiRespond(400, false, $action, "Missing required parameter: $paramName", null);
    }

    // Reject multi-statements, comments, and dangerous SQL keywords
    if (preg_match('/;|--|\/\*|\*\/|#|\x00/', $str)) {
        apiRespond(400, false, $action, "Unsafe characters detected in parameter: $paramName", null);
    }
    if (preg_match('/\b(UNION|INSERT|UPDATE|DELETE|DROP|ALTER|TRUNCATE|CREATE|REPLACE|GRANT|REVOKE|EXECUTE|CALL|SLEEP|BENCHMARK|LOAD_FILE|OUTFILE|DUMPFILE|INFORMATION_SCHEMA)\b/i', $str)) {
        apiRespond(400, false, $action, "Disallowed SQL keyword detected in parameter: $paramName", null);
    }

    return $str;
}

function apiIsFunctionError($value)
{
    if (!is_string($value)) {
        return false;
    }
    return (bool)preg_match('/^(Error\s+In\s+|Error:\s*)/i', ltrim($value));
}

function apiParseSelectOptions($html)
{
    $options = [];
    if (!is_string($html) || trim($html) === '') {
        return $options;
    }
    if (preg_match_all('/<option\s+([^>]*)>(.*?)<\/option>/is', $html, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $m) {
            $attrs = $m[1];
            $label = trim(html_entity_decode(strip_tags($m[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $value = '';
            $class = '';
            if (preg_match('/value\s*=\s*"([^"]*)"/i', $attrs, $vm)) {
                $value = $vm[1];
            } elseif (preg_match("/value\s*=\s*'([^']*)'/i", $attrs, $vm)) {
                $value = $vm[1];
            }
            if (preg_match('/class\s*=\s*"([^"]*)"/i', $attrs, $cm)) {
                $class = trim($cm[1]);
            }
            $selected = (bool)preg_match('/\bselected\b/i', $attrs);
            $options[] = [
                'value'    => $value,
                'label'    => $label,
                'class'    => $class,
                'selected' => $selected
            ];
        }
    }
    return $options;
}

function apiFetchApprovalHistoryRows($con, $tableName, $foreignKeyName, $id, $createdOnColumn, $order)
{
    $allowedDateColumns = ['created_on', 'approve_date', 'created_date'];
    $createdOnColumn = in_array($createdOnColumn, $allowedDateColumns, true) ? $createdOnColumn : 'created_on';
    $safeId = mysqli_real_escape_string($con, (string)$id);
    $safeOrder = (strtoupper((string)$order) === 'ASC') ? 'ASC' : 'DESC';

    $sql = "SELECT * FROM `$tableName` WHERE `$foreignKeyName` = '$safeId' ORDER BY `$createdOnColumn` $safeOrder, `id` $safeOrder";
    $res = mysqli_query($con, $sql);
    if (!$res) {
        return ['error' => mysqli_error($con), 'rows' => []];
    }

    $rawRows = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $rawRows[] = $row;
    }

    $formatted = [];
    $total = count($rawRows);
    for ($i = 0; $i < $total; $i++) {
        $row = $rawRows[$i];
        $prevIndex = ($safeOrder === 'DESC') ? ($i + 1) : ($i - 1);
        $timeDiff = '-';
        if (isset($rawRows[$prevIndex]) && !empty($row[$createdOnColumn]) && !empty($rawRows[$prevIndex][$createdOnColumn])) {
            try {
                $dCurrent = new DateTime($row[$createdOnColumn]);
                $dPrev    = new DateTime($rawRows[$prevIndex][$createdOnColumn]);
                $interval = $dPrev->diff($dCurrent);
                $timeDiff = "{$interval->days}d {$interval->h}h {$interval->i}m";
            } catch (Exception $e) {
                $timeDiff = '-';
            }
        }

        $remark  = $row['stage_remark'] ?? $row['remark'] ?? $row['sts_remark'] ?? '-';
        $message = $row['reqaprvlmsg'] ?? $row['aprvl_msg'] ?? $row['msg'] ?? $row['message'] ?? '-';
        $stageRaw = $row['reqaprvstg'] ?? $row['stage_no'] ?? $row['stage'] ?? '-';
        $stageLabel = is_numeric($stageRaw) ? (($stageRaw == 0) ? 'Initial' : ('Stage ' . $stageRaw)) : $stageRaw;

        $actionBy = $row['approver_name'] ?? $row['fullname'] ?? $row['action_by'] ?? null;
        if (!$actionBy) {
            $empId = $row['stat_msg_by'] ?? $row['approvedby'] ?? $row['approve_by'] ?? null;
            if ($empId) {
                $actionBy = function_exists('getemployeedetails') ? getemployeedetails($con, apiEsc($con, $empId)) : ('User #' . $empId);
            }
        }
        if (!$actionBy) {
            $actionBy = '-';
        }

        $createdOnRaw = $row[$createdOnColumn] ?? '-';
        $createdOnFmt = ($createdOnRaw !== '-' && strtotime($createdOnRaw)) ? date('d-m-Y h:i A', strtotime($createdOnRaw)) : $createdOnRaw;
        $ip = $row['ipaddress'] ?? $row['ip_address'] ?? $row['appv_ip'] ?? $row['ip'] ?? '-';

        $formatted[] = [
            'sr_no'             => $i + 1,
            'remark'            => $remark,
            'message'           => $message,
            'stage'             => $stageLabel,
            'stage_raw'         => $stageRaw,
            'action_by'         => $actionBy,
            'created_on'        => $createdOnFmt,
            'created_on_raw'    => $createdOnRaw,
            'ip_address'        => $ip,
            'time_difference'   => $timeDiff,
            'raw'               => $row
        ];
    }

    return ['error' => null, 'rows' => $formatted];
}

function apiGetActionCatalog()
{
    return [
        'getMenuById'                  => ['required' => ['menuurl'], 'optional' => []],
        'getDbResult'                  => ['required' => ['fieldname', 'table', 'where'], 'optional' => []],
        'getdeptid'                    => ['required' => ['employeeid'], 'optional' => []],
        'Checkcashstatus'              => ['required' => ['menuid'], 'optional' => []],
        'getdateformat'                => ['required' => [], 'optional' => []],
        'getTotalapprovalstage'        => ['required' => ['menuid'], 'optional' => ['min_amt', 'max_amt']],
        'getEmpByName'                 => ['required' => ['empdata'], 'optional' => []],
        'getEmpIdAprv'                 => ['required' => ['emp_type'], 'optional' => ['project_id', 'subproj_id', 'dept_id', 'reqby_id', 'orgn_id', 'menuid']],
        'getRoleApproverMissingReason' => ['required' => ['emp_type'], 'optional' => ['project_id', 'subproj_id', 'dept_id', 'reqby_id', 'orgn_id', 'menuid']],
        'getSpActivePendingDetails'    => ['required' => ['dtlsparentid'], 'optional' => ['refid', 'dtlstable', 'dtlsrefidcol', 'dtlsapprovercol', 'dtlsstatuscol', 'stage_no', 'stageColumnHistory', 'project_id', 'subproj_id', 'dept_id', 'creat_by', 'orgn_id', 'menuid', 'group_id_nm']],
        'getCpActivePendingDetails'    => ['required' => ['dtlsparentid'], 'optional' => ['refid', 'dtlstable', 'dtlsrefidcol', 'dtlsapprovercol', 'dtlsstatuscol', 'stage_no', 'stageColumnHistory', 'project_id', 'subproj_id', 'dept_id', 'creat_by', 'orgn_id', 'menuid']],
        'checkbutton'                  => ['required' => ['menuid', 'stage_no', 'status'], 'optional' => ['project_id', 'subproj_id', 'dept_id', 'request_amount', 'gettable', 'colfield1', 'refdata1', 'colfield2', 'colfield3', 'creat_by', 'stageColumnHistory', 'orgn_id', 'group_id_nm', 'group_id']],
        'payliststatuswith'            => ['required' => ['menuid', 'stage_no', 'status'], 'optional' => ['project_id', 'subproj_id', 'dept_id', 'request_amount', 'creat_by', 'dtlstable', 'dtlsrefidcol', 'dtlsapprovercol', 'dtlsstatuscol', 'tblid', 'refid', 'stageColumnHistory', 'orgn_id', 'group_id_nm', 'group_id', 'main_table_nm', 'main_table_stat_nm', 'main_table_stg_nm']],
        'getapprover'                  => ['required' => ['menuid', 'stage_no', 'status'], 'optional' => ['project_id', 'subproj_id', 'dept_id', 'request_amount', 'creat_by', 'histry_dtls', 'refcol_nm', 'rec_id', 'stscolmn', 'hstg_nm', 'dtlsapprovercol', 'orgn_id', 'group_id_nm', 'group_id']],
        'gettotal_pendingcount'        => ['required' => ['table', 'field', 'field2', 'menuid'], 'optional' => ['sub_prjvar', 'crt_empid', 'historytable', 'typefield', 'typevalue', 'dtlstable', 'dtlsrefidcol', 'dtlsapprovercol', 'dtlsstatuscol', 'tblid', 'amntfield', 'stageColNmHistory', 'orgnid_nm', 'group_id_nm']],
        'statuswithother'              => ['required' => ['table', 'fieldname', 'refid', 'stat', 'getfield'], 'optional' => ['statusColumnHistory']],
        'getstatus'                    => ['required' => ['table', 'fieldname', 'refid', 'getfield', 'refcolmn'], 'optional' => []],
        'getdynamicRemarks'            => ['required' => ['parent_id', 'stageno'], 'optional' => []],
        'getapcount'                   => ['required' => ['gettable', 'colfield1', 'colfield2', 'colfield3', 'refdata1', 'refdata2', 'getcol'], 'optional' => []],
        'checkisparallel'              => ['required' => ['mainparent_id', 'emp_id'], 'optional' => []],
        'getremark'                    => ['required' => ['menuid', 'apprvstageno', 'status'], 'optional' => ['request_amount']],
        'getapprovalremark'            => ['required' => ['menuId', 'table', 'mainId', 'stageNo'], 'optional' => ['refIdCol', 'stageNoCol', 'statusCol', 'requestAmount']],
        'getapprovaldetails'           => ['required' => ['menuid', 'stage_no', 'request_amount', 'mainid', 'status', 'table', 'refidcol', 'approvercol', 'statuscol'], 'optional' => ['project_id', 'subproj_id', 'dept_id', 'reqby_id', 'orgn_id', 'stageNoCol', 'group_id_nm', 'group_id']],
        'getstageno'                   => ['required' => ['refid', 'parentid', 'stage_no', 'table', 'refidcol', 'approvercol', 'statuscol'], 'optional' => ['project_id', 'subproj_id', 'dept_id', 'reqby_id', 'orgn_id', 'menuid', 'stageNoCol', 'group_id_nm', 'group_id']],
        'getmaster_typedetails'        => ['required' => ['master_type'], 'optional' => []],
        'getStsandStsdtlsStyle'        => ['required' => ['status'], 'optional' => []],
        'convertToIndianCurrency'      => ['required' => ['number'], 'optional' => []],
        'getSubtypeIds'                => ['required' => ['lnkwith'], 'optional' => []],
        'getBeneficiaryDetails'        => ['required' => ['subtypes', 'bene_id'], 'optional' => []],
        'getEmployeeselectOption'      => ['required' => [], 'optional' => []],
        'getemployeedetails'           => ['required' => ['employeeid'], 'optional' => []],
        'getallEmployeeselectOption'   => ['required' => [], 'optional' => []],
        'getAllemployeedetails'        => ['required' => ['employeeid'], 'optional' => ['isExcelExport']],
        'gettotal_otherpaymentcount'   => ['required' => ['table', 'field', 'field2', 'menuid'], 'optional' => ['sub_prjvar', 'crt_empid', 'historytable', 'typefield', 'typevalue', 'dtlstable', 'dtlsrefidcol', 'dtlsapprovercol', 'dtlsstatuscol', 'tblid', 'amntfield', 'stageColNmHistory', 'orgnid_nm', 'condition', 'group_id_nm']],
        'getAllemployeedetailsUpdate'  => ['required' => ['employeeid'], 'optional' => ['selected', 'isExcelExport']],
        'getOrgPrjSubprj'              => ['required' => ['empid'], 'optional' => []],
        'getemployeeid'                => ['required' => ['empid'], 'optional' => []],
        'getApprovalHistoryTable'      => ['required' => ['tableName', 'foreignKeyName', 'id', 'createdOnColumn'], 'optional' => ['order']],
        'listActions'                  => ['required' => [], 'optional' => []]
    ];
}

// -------------------------------------------------------------------------
// Read Request & Authenticate
// -------------------------------------------------------------------------
$input = apiReadRequest();

// Merge flat top-level fields with optional nested "params" object
$params = $input;
if (isset($input['params']) && is_array($input['params'])) {
    $params = array_merge($input, $input['params']);
}

$action = trim((string)apiParam($params, 'action', '', ['function', 'fn']));
if ($action === '') {
    apiRespond(400, false, '', 'Missing required parameter: action. Use action="listActions" to view available endpoints.', null);
}

$authResult = apiAuthenticate($con, $input);
if (!$authResult['ok']) {
    apiRespond($authResult['code'], false, $action, $authResult['message'], null);
}

// -------------------------------------------------------------------------
// Route Action to Main_Approval_Matrix_Function.php
// -------------------------------------------------------------------------
try {
    switch (strtolower($action)) {

        // 0. Action Discovery
        case 'listactions':
        case 'help':
            apiRespond(200, true, 'listActions', 'Available Approval Matrix API actions.', [
                'total_functions' => 38,
                'actions'         => apiGetActionCatalog()
            ]);
            break;

        // 1. getMenuById($con, $menuurl)
        case 'getmenubyid':
            $menuurl = apiEsc($con, apiRequireParam($params, 'menuurl', 'getMenuById'));
            $res = getMenuById($con, $menuurl);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getMenuById', $res, null);
            }
            apiRespond(200, true, 'getMenuById', 'Success.', ['menu_id' => $res]);
            break;

        // 2. getDbResult($con, $fieldname, $table, $where)
        case 'getdbresult':
            $fieldname = apiRequireIdentifier(apiRequireParam($params, 'fieldname', 'getDbResult'), 'fieldname', 'getDbResult');
            $table     = apiRequireIdentifier(apiRequireParam($params, 'table', 'getDbResult'), 'table', 'getDbResult');
            $whereRaw  = apiRequireParam($params, 'where', 'getDbResult');
            $where     = apiBuildSafeWhere($con, $whereRaw, 'getDbResult', 'where', false);
            $res = getDbResult($con, $fieldname, $table, $where);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getDbResult', $res, null);
            }
            apiRespond(200, true, 'getDbResult', 'Success.', ['value' => $res]);
            break;

        // 3. getdeptid($con, $employeeid)
        case 'getdeptid':
            $employeeid = apiEsc($con, apiRequireParam($params, 'employeeid', 'getdeptid', ['emp_id', 'empid']));
            $res = getdeptid($con, $employeeid);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getdeptid', $res, null);
            }
            apiRespond(200, true, 'getdeptid', 'Success.', ['department_id' => $res]);
            break;

        // 4. Checkcashstatus($con, $menuid)
        case 'checkcashstatus':
            $menuid = apiEsc($con, apiRequireParam($params, 'menuid', 'Checkcashstatus', ['menu_id', 'menuId']));
            $res = Checkcashstatus($con, $menuid);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'Checkcashstatus', $res, null);
            }
            apiRespond(200, true, 'Checkcashstatus', 'Success.', ['cash_range_status' => $res]);
            break;

        // 5. getdateformat($con)
        case 'getdateformat':
            $res = getdateformat($con);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getdateformat', $res, null);
            }
            apiRespond(200, true, 'getdateformat', 'Success.', ['date_format' => $res]);
            break;

        // 6. getTotalapprovalstage($con, $menuid, $min_amt = '', $max_amt = '')
        case 'gettotalapprovalstage':
            $menuid  = apiEsc($con, apiRequireParam($params, 'menuid', 'getTotalapprovalstage', ['menu_id', 'menuId']));
            $min_amt = apiEsc($con, apiParam($params, 'min_amt', ''));
            $max_amt = apiEsc($con, apiParam($params, 'max_amt', ''));
            $res = getTotalapprovalstage($con, $menuid, $min_amt, $max_amt);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getTotalapprovalstage', $res, null);
            }
            apiRespond(200, true, 'getTotalapprovalstage', 'Success.', ['total_stage' => $res]);
            break;

        // 7. getEmpByName($con, $empdata)
        case 'getempbyname':
            $empdata = apiRequireParam($params, 'empdata', 'getEmpByName', ['emp_ids']);
            $res = getEmpByName($con, $empdata);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getEmpByName', $res, null);
            }
            apiRespond(200, true, 'getEmpByName', 'Success.', [
                'names'           => is_array($res) ? array_values($res) : [],
                'names_csv'       => is_array($res) ? implode(', ', $res) : (string)$res
            ]);
            break;

        // 8. getEmpIdAprv($con, $emp_type, $project_id = '', $subproj_id = '', $dept_id = '', $reqby_id = '', $orgn_id = '', $menuid = '')
        case 'getempidaprv':
            $emp_type   = apiEsc($con, apiRequireParam($params, 'emp_type', 'getEmpIdAprv'));
            $project_id = apiEsc($con, apiParam($params, 'project_id', ''));
            $subproj_id = apiEsc($con, apiParam($params, 'subproj_id', ''));
            $dept_id    = apiEsc($con, apiParam($params, 'dept_id', ''));
            $reqby_id   = apiEsc($con, apiParam($params, 'reqby_id', ''));
            $orgn_id    = apiEsc($con, apiParam($params, 'orgn_id', ''));
            $menuid     = apiEsc($con, apiParam($params, 'menuid', '', ['menu_id', 'menuId']));
            $res = getEmpIdAprv($con, $emp_type, $project_id, $subproj_id, $dept_id, $reqby_id, $orgn_id, $menuid);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getEmpIdAprv', $res, null);
            }
            $ids = ($res !== '' && $res !== null) ? array_values(array_filter(array_map('trim', explode(',', (string)$res)), 'strlen')) : [];
            apiRespond(200, true, 'getEmpIdAprv', 'Success.', [
                'emp_ids_csv' => (string)$res,
                'emp_ids'     => $ids
            ]);
            break;

        // 9. getRoleApproverMissingReason($con, $emp_type, $project_id = '', $subproj_id = '', $dept_id = '', $reqby_id = '', $orgn_id = '', $menuid = '')
        case 'getroleapprovermissingreason':
            $emp_type   = apiEsc($con, apiRequireParam($params, 'emp_type', 'getRoleApproverMissingReason'));
            $project_id = apiEsc($con, apiParam($params, 'project_id', ''));
            $subproj_id = apiEsc($con, apiParam($params, 'subproj_id', ''));
            $dept_id    = apiEsc($con, apiParam($params, 'dept_id', ''));
            $reqby_id   = apiEsc($con, apiParam($params, 'reqby_id', ''));
            $orgn_id    = apiEsc($con, apiParam($params, 'orgn_id', ''));
            $menuid     = apiEsc($con, apiParam($params, 'menuid', '', ['menu_id', 'menuId']));
            $res = getRoleApproverMissingReason($con, $emp_type, $project_id, $subproj_id, $dept_id, $reqby_id, $orgn_id, $menuid);
            apiRespond(200, true, 'getRoleApproverMissingReason', 'Success.', ['reason' => $res]);
            break;

        // 10. getSpActivePendingDetails(...)
        case 'getspactivependingdetails':
            $dtlsparentid       = apiEsc($con, apiRequireParam($params, 'dtlsparentid', 'getSpActivePendingDetails'));
            $refid              = apiEsc($con, apiParam($params, 'refid', ''));
            $dtlstable          = apiOptionalIdentifier(apiParam($params, 'dtlstable', ''), 'dtlstable', 'getSpActivePendingDetails');
            $dtlsrefidcol       = apiOptionalIdentifier(apiParam($params, 'dtlsrefidcol', ''), 'dtlsrefidcol', 'getSpActivePendingDetails');
            $dtlsapprovercol    = apiOptionalIdentifier(apiParam($params, 'dtlsapprovercol', ''), 'dtlsapprovercol', 'getSpActivePendingDetails');
            $dtlsstatuscol      = apiOptionalIdentifier(apiParam($params, 'dtlsstatuscol', ''), 'dtlsstatuscol', 'getSpActivePendingDetails');
            $stage_no           = apiEsc($con, apiParam($params, 'stage_no', ''));
            $stageColumnHistory = apiOptionalIdentifier(apiParam($params, 'stageColumnHistory', ''), 'stageColumnHistory', 'getSpActivePendingDetails');
            $project_id         = apiEsc($con, apiParam($params, 'project_id', ''));
            $subproj_id         = apiEsc($con, apiParam($params, 'subproj_id', ''));
            $dept_id            = apiEsc($con, apiParam($params, 'dept_id', ''));
            $creat_by           = apiEsc($con, apiParam($params, 'creat_by', ''));
            $orgn_id            = apiEsc($con, apiParam($params, 'orgn_id', ''));
            $menuid             = apiEsc($con, apiParam($params, 'menuid', '', ['menu_id', 'menuId']));
            $group_id_nm        = apiOptionalIdentifier(apiParam($params, 'group_id_nm', ''), 'group_id_nm', 'getSpActivePendingDetails');

            $res = getSpActivePendingDetails(
                $con, $dtlsparentid, $refid, $dtlstable, $dtlsrefidcol, $dtlsapprovercol,
                $dtlsstatuscol, $stage_no, $stageColumnHistory, $project_id, $subproj_id,
                $dept_id, $creat_by, $orgn_id, $menuid, $group_id_nm
            );
            apiRespond(200, true, 'getSpActivePendingDetails', 'Success.', $res);
            break;

        // 11. getCpActivePendingDetails(...)
        case 'getcpactivependingdetails':
            $dtlsparentid       = apiEsc($con, apiRequireParam($params, 'dtlsparentid', 'getCpActivePendingDetails'));
            $refid              = apiEsc($con, apiParam($params, 'refid', ''));
            $dtlstable          = apiOptionalIdentifier(apiParam($params, 'dtlstable', ''), 'dtlstable', 'getCpActivePendingDetails');
            $dtlsrefidcol       = apiOptionalIdentifier(apiParam($params, 'dtlsrefidcol', ''), 'dtlsrefidcol', 'getCpActivePendingDetails');
            $dtlsapprovercol    = apiOptionalIdentifier(apiParam($params, 'dtlsapprovercol', ''), 'dtlsapprovercol', 'getCpActivePendingDetails');
            $dtlsstatuscol      = apiOptionalIdentifier(apiParam($params, 'dtlsstatuscol', ''), 'dtlsstatuscol', 'getCpActivePendingDetails');
            $stage_no           = apiEsc($con, apiParam($params, 'stage_no', ''));
            $stageColumnHistory = apiOptionalIdentifier(apiParam($params, 'stageColumnHistory', ''), 'stageColumnHistory', 'getCpActivePendingDetails');
            $project_id         = apiEsc($con, apiParam($params, 'project_id', ''));
            $subproj_id         = apiEsc($con, apiParam($params, 'subproj_id', ''));
            $dept_id            = apiEsc($con, apiParam($params, 'dept_id', ''));
            $creat_by           = apiEsc($con, apiParam($params, 'creat_by', ''));
            $orgn_id            = apiEsc($con, apiParam($params, 'orgn_id', ''));
            $menuid             = apiEsc($con, apiParam($params, 'menuid', '', ['menu_id', 'menuId']));

            $res = getCpActivePendingDetails(
                $con, $dtlsparentid, $refid, $dtlstable, $dtlsrefidcol, $dtlsapprovercol,
                $dtlsstatuscol, $stage_no, $stageColumnHistory, $project_id, $subproj_id,
                $dept_id, $creat_by, $orgn_id, $menuid
            );
            apiRespond(200, true, 'getCpActivePendingDetails', 'Success.', $res);
            break;

        // 12. checkbutton(...)
        case 'checkbutton':
            $menuid             = apiEsc($con, apiRequireParam($params, 'menuid', 'checkbutton', ['menu_id', 'menuId']));
            $stage_no           = apiEsc($con, apiRequireParam($params, 'stage_no', 'checkbutton'));
            $status             = apiEsc($con, apiRequireParam($params, 'status', 'checkbutton'));
            $project_id         = apiEsc($con, apiParam($params, 'project_id', ''));
            $subproj_id         = apiEsc($con, apiParam($params, 'subproj_id', ''));
            $dept_id            = apiEsc($con, apiParam($params, 'dept_id', ''));
            $request_amount     = apiEsc($con, apiParam($params, 'request_amount', ''));
            $gettable           = apiOptionalIdentifier(apiParam($params, 'gettable', ''), 'gettable', 'checkbutton');
            $colfield1          = apiOptionalIdentifier(apiParam($params, 'colfield1', ''), 'colfield1', 'checkbutton');
            $refdata1           = apiEsc($con, apiParam($params, 'refdata1', ''));
            $colfield2          = apiOptionalIdentifier(apiParam($params, 'colfield2', ''), 'colfield2', 'checkbutton');
            $colfield3          = apiOptionalIdentifier(apiParam($params, 'colfield3', ''), 'colfield3', 'checkbutton');
            $creat_by           = apiEsc($con, apiParam($params, 'creat_by', ''));
            $stageColumnHistory = apiOptionalIdentifier(apiParam($params, 'stageColumnHistory', ''), 'stageColumnHistory', 'checkbutton');
            $orgn_id            = apiEsc($con, apiParam($params, 'orgn_id', ''));
            $group_id_nm        = apiOptionalIdentifier(apiParam($params, 'group_id_nm', ''), 'group_id_nm', 'checkbutton');
            $group_id           = apiEsc($con, apiParam($params, 'group_id', ''));

            $res = checkbutton(
                $con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id,
                $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3,
                $creat_by, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id
            );
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'checkbutton', $res, null);
            }
            $ids = ($res !== '' && $res !== 0 && $res !== '0' && $res !== null)
                ? array_values(array_filter(array_map('trim', explode(',', (string)$res)), 'strlen'))
                : [];
            $canApprove = in_array((string)$authResult['user_id'], $ids, true);
            apiRespond(200, true, 'checkbutton', 'Success.', [
                'approver_ids_csv' => (string)$res,
                'approver_ids'     => $ids,
                'can_approve'      => $canApprove,
                'session_user_id'  => (string)$authResult['user_id'],
                'raw'              => $res
            ]);
            break;

        // 13. payliststatuswith(...)
        case 'payliststatuswith':
            $menuid             = apiEsc($con, apiRequireParam($params, 'menuid', 'payliststatuswith', ['menu_id', 'menuId']));
            $stage_no           = apiEsc($con, apiRequireParam($params, 'stage_no', 'payliststatuswith'));
            $status             = apiEsc($con, apiRequireParam($params, 'status', 'payliststatuswith'));
            $project_id         = apiEsc($con, apiParam($params, 'project_id', ''));
            $subproj_id         = apiEsc($con, apiParam($params, 'subproj_id', ''));
            $dept_id            = apiEsc($con, apiParam($params, 'dept_id', ''));
            $request_amount     = apiEsc($con, apiParam($params, 'request_amount', ''));
            $creat_by           = apiEsc($con, apiParam($params, 'creat_by', ''));
            $dtlstable          = apiOptionalIdentifier(apiParam($params, 'dtlstable', ''), 'dtlstable', 'payliststatuswith');
            $dtlsrefidcol       = apiOptionalIdentifier(apiParam($params, 'dtlsrefidcol', ''), 'dtlsrefidcol', 'payliststatuswith');
            $dtlsapprovercol    = apiOptionalIdentifier(apiParam($params, 'dtlsapprovercol', ''), 'dtlsapprovercol', 'payliststatuswith');
            $dtlsstatuscol      = apiOptionalIdentifier(apiParam($params, 'dtlsstatuscol', ''), 'dtlsstatuscol', 'payliststatuswith');
            $tblid              = apiOptionalIdentifier(apiParam($params, 'tblid', ''), 'tblid', 'payliststatuswith');
            $refid              = apiEsc($con, apiParam($params, 'refid', ''));
            $stageColumnHistory = apiOptionalIdentifier(apiParam($params, 'stageColumnHistory', ''), 'stageColumnHistory', 'payliststatuswith');
            $orgn_id            = apiEsc($con, apiParam($params, 'orgn_id', ''));
            $group_id_nm        = apiOptionalIdentifier(apiParam($params, 'group_id_nm', ''), 'group_id_nm', 'payliststatuswith');
            $group_id           = apiEsc($con, apiParam($params, 'group_id', ''));
            $main_table_nm      = apiOptionalIdentifier(apiParam($params, 'main_table_nm', ''), 'main_table_nm', 'payliststatuswith');
            $main_table_stat_nm = apiOptionalIdentifier(apiParam($params, 'main_table_stat_nm', ''), 'main_table_stat_nm', 'payliststatuswith');
            $main_table_stg_nm  = apiOptionalIdentifier(apiParam($params, 'main_table_stg_nm', ''), 'main_table_stg_nm', 'payliststatuswith');

            $res = payliststatuswith(
                $con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id,
                $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $dtlsapprovercol,
                $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id,
                $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm
            );
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'payliststatuswith', $res, null);
            }
            apiRespond(200, true, 'payliststatuswith', 'Success.', ['status_text' => $res]);
            break;

        // 14. getapprover(...)
        case 'getapprover':
            $menuid          = apiEsc($con, apiRequireParam($params, 'menuid', 'getapprover', ['menu_id', 'menuId']));
            $stage_no        = apiEsc($con, apiRequireParam($params, 'stage_no', 'getapprover'));
            $status          = apiEsc($con, apiRequireParam($params, 'status', 'getapprover'));
            $project_id      = apiEsc($con, apiParam($params, 'project_id', ''));
            $subproj_id      = apiEsc($con, apiParam($params, 'subproj_id', ''));
            $dept_id         = apiEsc($con, apiParam($params, 'dept_id', ''));
            $request_amount  = apiEsc($con, apiParam($params, 'request_amount', ''));
            $creat_by        = apiEsc($con, apiParam($params, 'creat_by', ''));
            $histry_dtls     = apiOptionalIdentifier(apiParam($params, 'histry_dtls', ''), 'histry_dtls', 'getapprover');
            $refcol_nm       = apiOptionalIdentifier(apiParam($params, 'refcol_nm', ''), 'refcol_nm', 'getapprover');
            $rec_id          = apiEsc($con, apiParam($params, 'rec_id', ''));
            $stscolmn        = apiOptionalIdentifier(apiParam($params, 'stscolmn', ''), 'stscolmn', 'getapprover');
            $hstg_nm         = apiOptionalIdentifier(apiParam($params, 'hstg_nm', ''), 'hstg_nm', 'getapprover');
            $dtlsapprovercol = apiOptionalIdentifier(apiParam($params, 'dtlsapprovercol', ''), 'dtlsapprovercol', 'getapprover');
            $orgn_id         = apiEsc($con, apiParam($params, 'orgn_id', ''));
            $group_id_nm     = apiOptionalIdentifier(apiParam($params, 'group_id_nm', ''), 'group_id_nm', 'getapprover');
            $group_id        = apiEsc($con, apiParam($params, 'group_id', ''));

            $res = getapprover(
                $con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id,
                $request_amount, $creat_by, $histry_dtls, $refcol_nm, $rec_id,
                $stscolmn, $hstg_nm, $dtlsapprovercol, $orgn_id, $group_id_nm, $group_id
            );
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getapprover', $res, null);
            }
            $ids = ($res !== '' && $res !== 0 && $res !== '0' && $res !== null)
                ? array_values(array_filter(array_map('trim', explode(',', (string)$res)), 'strlen'))
                : [];
            apiRespond(200, true, 'getapprover', 'Success.', [
                'approver_ids_csv' => (string)$res,
                'approver_ids'     => $ids,
                'raw'              => $res
            ]);
            break;

        // 15. gettotal_pendingcount(...)
        case 'gettotal_pendingcount':
            $table             = apiRequireIdentifier(apiRequireParam($params, 'table', 'gettotal_pendingcount'), 'table', 'gettotal_pendingcount');
            $field             = apiRequireIdentifier(apiRequireParam($params, 'field', 'gettotal_pendingcount'), 'field', 'gettotal_pendingcount');
            $field2            = apiRequireIdentifier(apiRequireParam($params, 'field2', 'gettotal_pendingcount'), 'field2', 'gettotal_pendingcount');
            $menuid            = apiEsc($con, apiRequireParam($params, 'menuid', 'gettotal_pendingcount', ['menu_id', 'menuId']));
            $sub_prjvar        = apiOptionalIdentifier(apiParam($params, 'sub_prjvar', ''), 'sub_prjvar', 'gettotal_pendingcount');
            $crt_empid         = apiOptionalIdentifier(apiParam($params, 'crt_empid', ''), 'crt_empid', 'gettotal_pendingcount');
            $historytable      = apiOptionalIdentifier(apiParam($params, 'historytable', ''), 'historytable', 'gettotal_pendingcount');
            $typefield         = apiOptionalIdentifier(apiParam($params, 'typefield', ''), 'typefield', 'gettotal_pendingcount');
            $typevalue         = apiEsc($con, apiParam($params, 'typevalue', ''));
            $dtlstable         = apiOptionalIdentifier(apiParam($params, 'dtlstable', ''), 'dtlstable', 'gettotal_pendingcount');
            $dtlsrefidcol      = apiOptionalIdentifier(apiParam($params, 'dtlsrefidcol', ''), 'dtlsrefidcol', 'gettotal_pendingcount');
            $dtlsapprovercol   = apiOptionalIdentifier(apiParam($params, 'dtlsapprovercol', ''), 'dtlsapprovercol', 'gettotal_pendingcount');
            $dtlsstatuscol     = apiOptionalIdentifier(apiParam($params, 'dtlsstatuscol', ''), 'dtlsstatuscol', 'gettotal_pendingcount');
            $tblid             = apiOptionalIdentifier(apiParam($params, 'tblid', ''), 'tblid', 'gettotal_pendingcount');
            $amntfield         = apiOptionalIdentifier(apiParam($params, 'amntfield', ''), 'amntfield', 'gettotal_pendingcount');
            $stageColNmHistory = apiOptionalIdentifier(apiParam($params, 'stageColNmHistory', ''), 'stageColNmHistory', 'gettotal_pendingcount');
            $orgnid_nm         = apiOptionalIdentifier(apiParam($params, 'orgnid_nm', ''), 'orgnid_nm', 'gettotal_pendingcount');
            $group_id_nm       = apiOptionalIdentifier(apiParam($params, 'group_id_nm', ''), 'group_id_nm', 'gettotal_pendingcount');

            $res = gettotal_pendingcount(
                $con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid,
                $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol,
                $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield,
                $stageColNmHistory, $orgnid_nm, $group_id_nm
            );
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'gettotal_pendingcount', $res, null);
            }
            apiRespond(200, true, 'gettotal_pendingcount', 'Success.', [
                'total_pending_count' => $res[0] ?? 0,
                'current_stage'       => $res[1] ?? '',
                'sub_condition'       => $res[2] ?? '',
                'raw'                 => $res
            ]);
            break;

        // 16. statuswithother($con, $table, $fieldname, $refid, $stat, $getfield, $statusColumnHistory = '')
        case 'statuswithother':
            $table               = apiRequireIdentifier(apiRequireParam($params, 'table', 'statuswithother'), 'table', 'statuswithother');
            $fieldname           = apiRequireIdentifier(apiRequireParam($params, 'fieldname', 'statuswithother'), 'fieldname', 'statuswithother');
            $refid               = apiEsc($con, apiRequireParam($params, 'refid', 'statuswithother'));
            $stat                = apiEsc($con, apiRequireParam($params, 'stat', 'statuswithother', ['status']));
            $getfield            = apiRequireIdentifier(apiRequireParam($params, 'getfield', 'statuswithother'), 'getfield', 'statuswithother');
            $statusColumnHistory = apiOptionalIdentifier(apiParam($params, 'statusColumnHistory', ''), 'statusColumnHistory', 'statuswithother');

            $res = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield, $statusColumnHistory);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'statuswithother', $res, null);
            }
            apiRespond(200, true, 'statuswithother', 'Success.', ['action_message' => $res]);
            break;

        // 17. getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn)
        case 'getstatus':
            $table     = apiRequireIdentifier(apiRequireParam($params, 'table', 'getstatus'), 'table', 'getstatus');
            $fieldname = apiRequireIdentifier(apiRequireParam($params, 'fieldname', 'getstatus'), 'fieldname', 'getstatus');
            $refid     = apiEsc($con, apiRequireParam($params, 'refid', 'getstatus'));
            $getfield  = apiRequireIdentifier(apiRequireParam($params, 'getfield', 'getstatus'), 'getfield', 'getstatus');
            $refcolmn  = apiRequireIdentifier(apiRequireParam($params, 'refcolmn', 'getstatus'), 'refcolmn', 'getstatus');

            $res = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getstatus', $res, null);
            }
            apiRespond(200, true, 'getstatus', 'Success.', ['status_remark' => $res]);
            break;

        // 18. getdynamicRemarks($con, $parent_id, $stageno)
        case 'getdynamicremarks':
            $parent_id = apiEsc($con, apiRequireParam($params, 'parent_id', 'getdynamicRemarks'));
            $stageno   = apiEsc($con, apiRequireParam($params, 'stageno', 'getdynamicRemarks', ['stage_no']));
            $res = getdynamicRemarks($con, $parent_id, $stageno);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getdynamicRemarks', $res, null);
            }
            apiRespond(200, true, 'getdynamicRemarks', 'Success.', ['remarks' => $res]);
            break;

        // 19. getapcount($con, $gettable, $colfield1, $colfield2, $colfield3, $refdata1, $refdata2, $getcol)
        case 'getapcount':
            $gettable  = apiRequireIdentifier(apiRequireParam($params, 'gettable', 'getapcount'), 'gettable', 'getapcount');
            $colfield1 = apiRequireIdentifier(apiRequireParam($params, 'colfield1', 'getapcount'), 'colfield1', 'getapcount');
            $colfield2 = apiRequireIdentifier(apiRequireParam($params, 'colfield2', 'getapcount'), 'colfield2', 'getapcount');
            $colfield3 = apiRequireIdentifier(apiRequireParam($params, 'colfield3', 'getapcount'), 'colfield3', 'getapcount');
            $refdata1  = apiEsc($con, apiRequireParam($params, 'refdata1', 'getapcount'));
            $refdata2  = apiEsc($con, apiRequireParam($params, 'refdata2', 'getapcount'));
            $getcol    = apiRequireIdentifier(apiRequireParam($params, 'getcol', 'getapcount'), 'getcol', 'getapcount');

            $res = getapcount($con, $gettable, $colfield1, $colfield2, $colfield3, $refdata1, $refdata2, $getcol);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getapcount', $res, null);
            }
            apiRespond(200, true, 'getapcount', 'Success.', ['count' => $res]);
            break;

        // 20. checkisparallel($con, $mainparent_id, $emp_id)
        case 'checkisparallel':
            $mainparent_id = apiEsc($con, apiRequireParam($params, 'mainparent_id', 'checkisparallel'));
            $emp_id        = apiEsc($con, apiRequireParam($params, 'emp_id', 'checkisparallel', ['empid', 'employeeid']));
            $res = checkisparallel($con, $mainparent_id, $emp_id);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'checkisparallel', $res, null);
            }
            apiRespond(200, true, 'checkisparallel', 'Success.', [
                'detail_parent_id' => $res[0] ?? 0,
                'is_parallel'      => $res[1] ?? 0,
                'raw'              => $res
            ]);
            break;

        // 21. getremark($con, $menuid, $apprvstageno, $status, $request_amount = '')
        case 'getremark':
            $menuid         = apiEsc($con, apiRequireParam($params, 'menuid', 'getremark', ['menu_id', 'menuId']));
            $apprvstageno   = apiEsc($con, apiRequireParam($params, 'apprvstageno', 'getremark', ['stage_no']));
            $status         = apiEsc($con, apiRequireParam($params, 'status', 'getremark'));
            $request_amount = apiEsc($con, apiParam($params, 'request_amount', ''));

            $res = getremark($con, $menuid, $apprvstageno, $status, $request_amount);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getremark', $res, null);
            }
            apiRespond(200, true, 'getremark', 'Success.', ['remark' => $res]);
            break;

        // 22. getapprovalremark($con, $menuId, $table, $mainId, $stageNo, $refIdCol = '', $stageNoCol = '', $statusCol = '', $requestAmount = '')
        case 'getapprovalremark':
            $menuId        = apiEsc($con, apiRequireParam($params, 'menuId', 'getapprovalremark', ['menuid', 'menu_id']));
            $table         = apiRequireIdentifier(apiRequireParam($params, 'table', 'getapprovalremark'), 'table', 'getapprovalremark');
            $mainId        = apiEsc($con, apiRequireParam($params, 'mainId', 'getapprovalremark', ['mainid', 'main_id']));
            $stageNo       = apiEsc($con, apiRequireParam($params, 'stageNo', 'getapprovalremark', ['stage_no']));
            $refIdCol      = apiOptionalIdentifier(apiParam($params, 'refIdCol', '', ['refidcol']), 'refIdCol', 'getapprovalremark');
            $stageNoCol    = apiOptionalIdentifier(apiParam($params, 'stageNoCol', '', ['stagenocol']), 'stageNoCol', 'getapprovalremark');
            $statusCol     = apiOptionalIdentifier(apiParam($params, 'statusCol', '', ['statuscol']), 'statusCol', 'getapprovalremark');
            $requestAmount = apiEsc($con, apiParam($params, 'requestAmount', '', ['request_amount']));

            $res = getapprovalremark($con, $menuId, $table, $mainId, $stageNo, $refIdCol, $stageNoCol, $statusCol, $requestAmount);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getapprovalremark', $res, null);
            }
            apiRespond(200, true, 'getapprovalremark', 'Success.', ['approval_remark' => $res]);
            break;

        // 23. getapprovaldetails(...)
        case 'getapprovaldetails':
            $menuid         = apiEsc($con, apiRequireParam($params, 'menuid', 'getapprovaldetails', ['menu_id', 'menuId']));
            $stage_no       = apiEsc($con, apiRequireParam($params, 'stage_no', 'getapprovaldetails'));
            $request_amount = apiEsc($con, apiRequireParam($params, 'request_amount', 'getapprovaldetails'));
            $mainid         = apiEsc($con, apiRequireParam($params, 'mainid', 'getapprovaldetails', ['mainId', 'main_id']));
            $status         = apiEsc($con, apiRequireParam($params, 'status', 'getapprovaldetails'));
            $table          = apiRequireIdentifier(apiRequireParam($params, 'table', 'getapprovaldetails'), 'table', 'getapprovaldetails');
            $refidcol       = apiRequireIdentifier(apiRequireParam($params, 'refidcol', 'getapprovaldetails'), 'refidcol', 'getapprovaldetails');
            $approvercol    = apiRequireIdentifier(apiRequireParam($params, 'approvercol', 'getapprovaldetails'), 'approvercol', 'getapprovaldetails');
            $statuscol      = apiRequireIdentifier(apiRequireParam($params, 'statuscol', 'getapprovaldetails'), 'statuscol', 'getapprovaldetails');
            $project_id     = apiEsc($con, apiParam($params, 'project_id', ''));
            $subproj_id     = apiEsc($con, apiParam($params, 'subproj_id', ''));
            $dept_id        = apiEsc($con, apiParam($params, 'dept_id', ''));
            $reqby_id       = apiEsc($con, apiParam($params, 'reqby_id', ''));
            $orgn_id        = apiEsc($con, apiParam($params, 'orgn_id', ''));
            $stageNoCol     = apiOptionalIdentifier(apiParam($params, 'stageNoCol', '', ['stagenocol']), 'stageNoCol', 'getapprovaldetails');
            $group_id_nm    = apiOptionalIdentifier(apiParam($params, 'group_id_nm', ''), 'group_id_nm', 'getapprovaldetails');
            $group_id       = apiEsc($con, apiParam($params, 'group_id', ''));

            $res = getapprovaldetails(
                $con, $menuid, $stage_no, $request_amount, $mainid, $status, $table,
                $refidcol, $approvercol, $statuscol, $project_id, $subproj_id, $dept_id,
                $reqby_id, $orgn_id, $stageNoCol, $group_id_nm, $group_id
            );
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getapprovaldetails', $res, null);
            }
            if (!is_array($res)) {
                apiRespond(200, true, 'getapprovaldetails', 'No approval details returned.', ['raw' => $res]);
            }
            apiRespond(200, true, 'getapprovaldetails', 'Success.', [
                'new_status'           => $res[0] ?? null,
                'current_stage'        => $res[1] ?? null,
                'approval_status'      => $res[2] ?? null,
                'remark'               => $res[3] ?? null,
                'approval_stage_no'    => $res[4] ?? null,
                'group_check_id'       => $res[5] ?? null,
                'raw'                  => $res
            ]);
            break;

        // 24. getstageno(...)
        case 'getstageno':
            $refid       = apiEsc($con, apiRequireParam($params, 'refid', 'getstageno'));
            $parentid    = apiEsc($con, apiRequireParam($params, 'parentid', 'getstageno', ['parent_id']));
            $stage_no    = apiEsc($con, apiRequireParam($params, 'stage_no', 'getstageno'));
            $table       = apiRequireIdentifier(apiRequireParam($params, 'table', 'getstageno'), 'table', 'getstageno');
            $refidcol    = apiRequireIdentifier(apiRequireParam($params, 'refidcol', 'getstageno'), 'refidcol', 'getstageno');
            $approvercol = apiRequireIdentifier(apiRequireParam($params, 'approvercol', 'getstageno'), 'approvercol', 'getstageno');
            $statuscol   = apiRequireIdentifier(apiRequireParam($params, 'statuscol', 'getstageno'), 'statuscol', 'getstageno');
            $project_id  = apiEsc($con, apiParam($params, 'project_id', ''));
            $subproj_id  = apiEsc($con, apiParam($params, 'subproj_id', ''));
            $dept_id     = apiEsc($con, apiParam($params, 'dept_id', ''));
            $reqby_id    = apiEsc($con, apiParam($params, 'reqby_id', ''));
            $orgn_id     = apiEsc($con, apiParam($params, 'orgn_id', ''));
            $menuid      = apiEsc($con, apiParam($params, 'menuid', '', ['menu_id', 'menuId']));
            $stageNoCol  = apiOptionalIdentifier(apiParam($params, 'stageNoCol', '', ['stagenocol']), 'stageNoCol', 'getstageno');
            $group_id_nm = apiOptionalIdentifier(apiParam($params, 'group_id_nm', ''), 'group_id_nm', 'getstageno');
            $group_id    = apiEsc($con, apiParam($params, 'group_id', ''));

            $res = getstageno(
                $con, $refid, $parentid, $stage_no, $table, $refidcol, $approvercol,
                $statuscol, $project_id, $subproj_id, $dept_id, $reqby_id, $orgn_id,
                $menuid, $stageNoCol, $group_id_nm, $group_id
            );
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getstageno', $res, null);
            }
            apiRespond(200, true, 'getstageno', 'Success.', [
                'new_status'      => $res[0] ?? null,
                'current_stage'   => $res[1] ?? null,
                'approval_status' => $res[2] ?? null,
                'group_check_id'  => $res[3] ?? null,
                'raw'             => $res
            ]);
            break;

        // 25. getmaster_typedetails($con, $master_type)
        case 'getmaster_typedetails':
            $master_type = apiEsc($con, apiRequireParam($params, 'master_type', 'getmaster_typedetails'));
            $res = getmaster_typedetails($con, $master_type);
            $rows = [];
            if ($res instanceof mysqli_result) {
                while ($row = mysqli_fetch_assoc($res)) {
                    $rows[] = $row;
                }
                mysqli_free_result($res);
            }
            apiRespond(200, true, 'getmaster_typedetails', 'Success.', [
                'count' => count($rows),
                'rows'  => $rows
            ]);
            break;

        // 26. getStsandStsdtlsStyle($status)
        case 'getstsandstsdtlsstyle':
            $status = apiRequireParam($params, 'status', 'getStsandStsdtlsStyle');
            $res = getStsandStsdtlsStyle($status);
            apiRespond(200, true, 'getStsandStsdtlsStyle', 'Success.', $res);
            break;

        // 27. convertToIndianCurrency($number)
        case 'converttoindiancurrency':
            $number = apiRequireParam($params, 'number', 'convertToIndianCurrency', ['amount']);
            if (!is_numeric($number)) {
                apiRespond(400, false, 'convertToIndianCurrency', 'Parameter number must be numeric.', null);
            }
            $res = convertToIndianCurrency((float)$number);
            apiRespond(200, true, 'convertToIndianCurrency', 'Success.', [
                'number' => (float)$number,
                'words'  => trim($res)
            ]);
            break;

        // 28. getSubtypeIds($con, $lnkwith)
        case 'getsubtypeids':
            $lnkwith = (string)apiRequireParam($params, 'lnkwith', 'getSubtypeIds');
            $res = getSubtypeIds($con, $lnkwith);
            $ids = ($res !== '') ? array_values(array_filter(array_map('trim', explode(',', $res)), 'strlen')) : [];
            apiRespond(200, true, 'getSubtypeIds', 'Success.', [
                'subtype_ids_csv' => $res,
                'subtype_ids'     => $ids
            ]);
            break;

        // 29. getBeneficiaryDetails($con, $subtypes, $bene_id)
        case 'getbeneficiarydetails':
            $subtypesRaw = apiRequireParam($params, 'subtypes', 'getBeneficiaryDetails');
            if (is_array($subtypesRaw)) {
                $subtypeArr = $subtypesRaw;
            } else {
                $subtypeArr = explode(',', (string)$subtypesRaw);
            }
            $cleanSubtypes = [];
            foreach ($subtypeArr as $st) {
                $st = trim((string)$st);
                if ($st !== '') {
                    if (!ctype_digit($st)) {
                        apiRespond(400, false, 'getBeneficiaryDetails', 'Parameter subtypes must contain numeric IDs only.', null);
                    }
                    $cleanSubtypes[] = (int)$st;
                }
            }
            if (empty($cleanSubtypes)) {
                apiRespond(400, false, 'getBeneficiaryDetails', 'Parameter subtypes cannot be empty.', null);
            }
            $subtypes = implode(',', array_unique($cleanSubtypes));
            $bene_id  = apiEsc($con, apiRequireParam($params, 'bene_id', 'getBeneficiaryDetails'));
            $res = getBeneficiaryDetails($con, $subtypes, $bene_id);
            apiRespond(200, true, 'getBeneficiaryDetails', 'Success.', $res);
            break;

        // 30. getEmployeeselectOption($con)
        case 'getemployeeselectoption':
            $html = getEmployeeselectOption($con);
            if (apiIsFunctionError($html)) {
                apiRespond(500, false, 'getEmployeeselectOption', $html, null);
            }
            apiRespond(200, true, 'getEmployeeselectOption', 'Success.', [
                'html'    => $html,
                'options' => apiParseSelectOptions($html)
            ]);
            break;

        // 31. getemployeedetails($con, $employeeid)
        case 'getemployeedetails':
            $employeeid = apiEsc($con, apiRequireParam($params, 'employeeid', 'getemployeedetails', ['emp_id', 'empid']));
            $res = getemployeedetails($con, $employeeid);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getemployeedetails', $res, null);
            }
            apiRespond(200, true, 'getemployeedetails', 'Success.', ['employee_details' => $res]);
            break;

        // 32. getallEmployeeselectOption($con)
        case 'getallemployeeselectoption':
            $html = getallEmployeeselectOption($con);
            if (apiIsFunctionError($html)) {
                apiRespond(500, false, 'getallEmployeeselectOption', $html, null);
            }
            apiRespond(200, true, 'getallEmployeeselectOption', 'Success.', [
                'html'    => $html,
                'options' => apiParseSelectOptions($html)
            ]);
            break;

        // 33. getAllemployeedetails($con, $employeeid, $isExcelExport = false)
        case 'getallemployeedetails':
            $employeeid    = apiEsc($con, apiRequireParam($params, 'employeeid', 'getAllemployeedetails', ['emp_id', 'empid']));
            $isExcelExport = apiToBool(apiParam($params, 'isExcelExport', false, ['is_excel_export']));
            $res = getAllemployeedetails($con, $employeeid, $isExcelExport);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getAllemployeedetails', $res, null);
            }
            apiRespond(200, true, 'getAllemployeedetails', 'Success.', ['employee_details' => $res]);
            break;

        // 34. gettotal_otherpaymentcount(...)
        case 'gettotal_otherpaymentcount':
            $table             = apiRequireIdentifier(apiRequireParam($params, 'table', 'gettotal_otherpaymentcount'), 'table', 'gettotal_otherpaymentcount');
            $field             = apiRequireIdentifier(apiRequireParam($params, 'field', 'gettotal_otherpaymentcount'), 'field', 'gettotal_otherpaymentcount');
            $field2            = apiRequireIdentifier(apiRequireParam($params, 'field2', 'gettotal_otherpaymentcount'), 'field2', 'gettotal_otherpaymentcount');
            $menuid            = apiEsc($con, apiRequireParam($params, 'menuid', 'gettotal_otherpaymentcount', ['menu_id', 'menuId']));
            $sub_prjvar        = apiOptionalIdentifier(apiParam($params, 'sub_prjvar', ''), 'sub_prjvar', 'gettotal_otherpaymentcount');
            $crt_empid         = apiOptionalIdentifier(apiParam($params, 'crt_empid', ''), 'crt_empid', 'gettotal_otherpaymentcount');
            $historytable      = apiOptionalIdentifier(apiParam($params, 'historytable', ''), 'historytable', 'gettotal_otherpaymentcount');
            $typefield         = apiOptionalIdentifier(apiParam($params, 'typefield', ''), 'typefield', 'gettotal_otherpaymentcount');
            $typevalue         = apiEsc($con, apiParam($params, 'typevalue', ''));
            $dtlstable         = apiOptionalIdentifier(apiParam($params, 'dtlstable', ''), 'dtlstable', 'gettotal_otherpaymentcount');
            $dtlsrefidcol      = apiOptionalIdentifier(apiParam($params, 'dtlsrefidcol', ''), 'dtlsrefidcol', 'gettotal_otherpaymentcount');
            $dtlsapprovercol   = apiOptionalIdentifier(apiParam($params, 'dtlsapprovercol', ''), 'dtlsapprovercol', 'gettotal_otherpaymentcount');
            $dtlsstatuscol     = apiOptionalIdentifier(apiParam($params, 'dtlsstatuscol', ''), 'dtlsstatuscol', 'gettotal_otherpaymentcount');
            $tblid             = apiOptionalIdentifier(apiParam($params, 'tblid', ''), 'tblid', 'gettotal_otherpaymentcount');
            $amntfield         = apiOptionalIdentifier(apiParam($params, 'amntfield', ''), 'amntfield', 'gettotal_otherpaymentcount');
            $stageColNmHistory = apiOptionalIdentifier(apiParam($params, 'stageColNmHistory', ''), 'stageColNmHistory', 'gettotal_otherpaymentcount');
            $orgnid_nm         = apiOptionalIdentifier(apiParam($params, 'orgnid_nm', ''), 'orgnid_nm', 'gettotal_otherpaymentcount');
            $conditionRaw      = apiParam($params, 'condition', '');
            $condition         = apiBuildSafeWhere($con, $conditionRaw, 'gettotal_otherpaymentcount', 'condition', true);
            $group_id_nm       = apiOptionalIdentifier(apiParam($params, 'group_id_nm', ''), 'group_id_nm', 'gettotal_otherpaymentcount');

            $res = gettotal_otherpaymentcount(
                $con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid,
                $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol,
                $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield,
                $stageColNmHistory, $orgnid_nm, $condition, $group_id_nm
            );
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'gettotal_otherpaymentcount', $res, null);
            }
            apiRespond(200, true, 'gettotal_otherpaymentcount', 'Success.', [
                'total_pending_count' => $res[0] ?? 0,
                'current_stage'       => $res[1] ?? '',
                'sub_condition'       => $res[2] ?? '',
                'raw'                 => $res
            ]);
            break;

        // 35. getAllemployeedetailsUpdate($con, $employeeid, $selected = '', $isExcelExport = false)
        case 'getallemployeedetailsupdate':
            $employeeid    = apiEsc($con, apiRequireParam($params, 'employeeid', 'getAllemployeedetailsUpdate', ['emp_id', 'empid']));
            $selected      = apiParam($params, 'selected', '');
            $isExcelExport = apiToBool(apiParam($params, 'isExcelExport', false, ['is_excel_export']));
            $html = getAllemployeedetailsUpdate($con, $employeeid, $selected, $isExcelExport);
            if (apiIsFunctionError($html)) {
                apiRespond(500, false, 'getAllemployeedetailsUpdate', $html, null);
            }
            apiRespond(200, true, 'getAllemployeedetailsUpdate', 'Success.', [
                'html'    => $html,
                'options' => apiParseSelectOptions($html)
            ]);
            break;

        // 36. getOrgPrjSubprj($con, $empid)
        case 'getorgprjsubprj':
            $empid = apiEsc($con, apiRequireParam($params, 'empid', 'getOrgPrjSubprj', ['emp_id', 'employeeid']));
            $res = getOrgPrjSubprj($con, $empid);
            if (apiIsFunctionError($res)) {
                apiRespond(500, false, 'getOrgPrjSubprj', $res, null);
            }
            apiRespond(200, true, 'getOrgPrjSubprj', 'Success.', is_array($res) ? [
                'org_nm'    => $res[0] ?? null,
                'prj_id'    => $res[1] ?? null,
                'subprj_id' => $res[2] ?? null,
                'raw'       => $res
            ] : null);
            break;

        // 37. getemployeeid($con, $empid)
        case 'getemployeeid':
            $empid = apiEsc($con, apiRequireParam($params, 'empid', 'getemployeeid', ['emp_id', 'employeeid']));
            $res = getemployeeid($con, $empid);
            apiRespond(200, true, 'getemployeeid', 'Success.', ['employee_id' => $res]);
            break;

        // 38. getApprovalHistoryTable($con, $tableName, $foreignKeyName, $id, $createdOnColumn, $order = 'DESC')
        case 'getapprovalhistorytable':
            $tableName       = apiRequireIdentifier(apiRequireParam($params, 'tableName', 'getApprovalHistoryTable', ['table_name', 'table']), 'tableName', 'getApprovalHistoryTable');
            $foreignKeyName  = apiRequireIdentifier(apiRequireParam($params, 'foreignKeyName', 'getApprovalHistoryTable', ['foreign_key_name', 'refidcol']), 'foreignKeyName', 'getApprovalHistoryTable');
            $id              = apiRequireParam($params, 'id', 'getApprovalHistoryTable', ['refid']);
            $createdOnColumn = (string)apiRequireParam($params, 'createdOnColumn', 'getApprovalHistoryTable', ['created_on_column']);
            $order           = (string)apiParam($params, 'order', 'DESC');

            $html = getApprovalHistoryTable($con, $tableName, $foreignKeyName, $id, $createdOnColumn, $order);
            $structured = apiFetchApprovalHistoryRows($con, $tableName, $foreignKeyName, $id, $createdOnColumn, $order);
            if ($structured['error'] !== null) {
                apiRespond(500, false, 'getApprovalHistoryTable', 'Error fetching approval history: ' . $structured['error'], null);
            }
            apiRespond(200, true, 'getApprovalHistoryTable', 'Success.', [
                'count' => count($structured['rows']),
                'rows'  => $structured['rows'],
                'html'  => $html
            ]);
            break;

        default:
            apiRespond(404, false, $action, "Unknown action '$action'. Use action='listActions' to view all supported actions.", [
                'available_actions' => array_keys(apiGetActionCatalog())
            ]);
            break;
    }
} catch (Throwable $e) {
    apiRespond(500, false, $action, 'Internal API error: ' . $e->getMessage(), null);
}
