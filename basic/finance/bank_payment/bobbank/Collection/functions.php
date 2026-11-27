<?php

/** 
 * Sanitize input to prevent XSS attacks.
 * @param string $value The input value to sanitize.
 * @return string The sanitized value or 'Not Available' if empty.
 */
function safe($value)
{
    return !empty($value) ? htmlspecialchars($value) : 'Not Available';
}

/**
 * Check account number based on the subtype and account number.
 * Mandatory fields: $con , subtype_id , account_no
 * Returns id if found, otherwise null.
 */
function checkAccountNum($con, $subtype, $account_no)
{
    $query  = mysqli_query($con, "SELECT id FROM fin_beneficiary_accuntdtls WHERE subtype = '$subtype' AND account_no = '$account_no'");
    $result = mysqli_fetch_object($query);
    return $result ? $result->id : null;
}

/** Check whether a bank statement is already mapped.
 * add page and edit page
 * through Exception
 */
function checkDuplicateCollectionStatement($con, $mapId, $excludeId = null)
{
    $mapId = mysqli_real_escape_string($con, $mapId);

    $query = "SELECT `id`, `req_no` FROM `fin_coll_stmt_map` WHERE `bnk_stmt_id` = '$mapId' AND `apv_status` != '6'";

    // During edit, exclude the current record
    if (!empty($excludeId)) {
        $excludeId = mysqli_real_escape_string($con, $excludeId);

        $query .= " AND `id` != '$excludeId'";
    }

    $query .= " LIMIT 1";

    $result = mysqli_query($con, $query);

    if (!$result) {
        throw new Exception("Failed to check duplicate mapping: " . mysqli_error($con));
    }

    return mysqli_fetch_assoc($result);
}

/**
 * its returns the subtype
 *
 * @return array
 */
function getSubTypeMap()
{
    return [
        1 => [
            'type'       => 'Supplier',
            'table'      => 'prj_supplier',
            'name'       => 'supplier_name',
            'act_status' => 'status',
            'apv_status' => 'sup_status'
        ]
    ];
}

/**
 * Fetch beneficiary records based on subtype configuration.
 * Mandatory fields: $con , subtype_id
 * Returns an array ($data)
 */
function getBeneficiaryRecords($con, $subtype)
{
    $subtype = (int)$subtype;

    if (empty($subtype)) {
        return [];
    }
    //---19.08.2026
    // Get subtype configuration
    $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id` = '$subtype'"
    );

    $res = mysqli_fetch_object($sql);

    if (!$res || empty($res->lnkwith) || empty($res->col_nm)) {
        return [];
    }

    $lnkwith = $res->lnkwith;
    $col_nm = $res->col_nm;

    $data = [];
    
    //=====================NEW====================
    //------ Employee
    if ($lnkwith == 'mstr_emp') { 
        $qury=mysqli_query($con,"SELECT x.ref_id, x.position,x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.status = '1' UNION SELECT x.ref_id, x.position,x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.status = '1' ORDER BY id ASC");
        while ($row = mysqli_fetch_assoc($qury)) {

            $data[] = [
                'id' => $row['id'],
                'name' => $row['name'] . ' (' .
                    $row['dept_name'] . ', ' .
                    $row['position'] . ', ' .
                    $row['employee_id'] . ')'
            ];
        }
    } 
    //-------- Operator
    elseif ($lnkwith == 'prj_optr_master') {

        $qury = mysqli_query($con, "SELECT `id`, `operatorid`, `operatorcontact`, `$col_nm`  FROM `$lnkwith`"
        );

        while ($row = mysqli_fetch_assoc($qury)) {

            $data[] = [
                'id' => $row['id'],
                'name' => $row[$col_nm] . ' (' . $row['operatorid'] . ', ' . $row['operatorcontact'] . ')'
            ];
        }
    }
    //----------- Other Beneficiary Types
    else{
        $col_nm_status = '';

        if ($lnkwith == "prj_supplier") {
            $col_nm_status = " WHERE `sup_status`='1' AND `status`='1' ";
        }

        if ($lnkwith == "prj_vendor") {
            $col_nm_status = " WHERE `vendor_status`='1' AND `status`='1' ";
        }

        if ($lnkwith == "prj_transport") {
            $col_nm_status = " WHERE `tport_status`='1' AND `status`='1' ";
        }

        if ($lnkwith == "fin_customers") {
            $col_nm_status = " WHERE `cust_status`='1' AND `status`='1' ";
        }

        if ($lnkwith == "prj_creditor") {
            $col_nm_status = " WHERE `cred_status`='1' AND `status`='1' ";
        }

        if ($lnkwith == "fin_gst_slab") {
            $col_nm_status = " WHERE `status`='1' ";
        }

        $qury = mysqli_query($con,"SELECT `id`, `$col_nm` FROM `$lnkwith` $col_nm_status"
        );

        while ($row = mysqli_fetch_assoc($qury)) {

            $data[] = [
                'id' => $row['id'],
                'name' => $row[$col_nm] . ' (' . $row['id'] . ')'
            ];
        }
    }
    return $data;
    //====================OLD======================
    /*$subtypeMap = getSubTypeMap();

    if (!isset($subtypeMap[$subtype])) {
        return [];
    }

    $table = $subtypeMap[$subtype]['table'];
    $column = $subtypeMap[$subtype]['name'];
    $activeColumn = $subtypeMap[$subtype]['act_status'];
    $approvalColumn = $subtypeMap[$subtype]['apv_status'];

    $where = [];

    // Active status condition
    if (!empty($activeColumn)) {
        $where[] = "`$activeColumn` = '1'";
    }

    // Approval status condition
    if (!empty($approvalColumn)) {
        $where[] = "`$approvalColumn` = '1'";
    }

    $whereSql = !empty($where) ? ' WHERE ' . implode(' AND ', $where) : '';

    $sql = "SELECT `id`, `$column` AS `name` FROM `$table` $whereSql ORDER BY `$column` ASC";

    $result = mysqli_query($con, $sql);

    if (!$result) {
        return [];
    }

    $data = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = [
            'id' => $row['id'],
            'name' => $row['name']
        ];
    }

    return $data;*/
}

/**
 * Fetch project records based on organisation configuration.
 * Mandatory fields: $con , org_id
 * Returns an array ($projectData)
 */
function getProjectRecords($con, $org_id)
{
    $org_id = mysqli_real_escape_string($con, $org_id);

    if (empty($org_id)) {
        return [];
    }

    $query = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE ptype_org = '$org_id' OR ptype ='Corporate' ORDER BY pname");

    if (!$query) {
        return [];
    }

    $projectData = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $projectData[] = [
            'id'   => $row['id'],
            'name' => $row['pname']
        ];
    }

    return $projectData;
}

/**
 * Fetch sub-project records based on project configuration.
 * Mandatory fields: $con , prj_id
 * Returns an array ($subProjectData)
 */
function getSubprojectRecords($con, $prj_id)
{
    $prj_id = mysqli_real_escape_string($con, $prj_id);

    if (empty($prj_id)) {
        return false;
    }

    $query = mysqli_query($con, "SELECT id, spname FROM prj_subproject WHERE pid = '$prj_id' AND status = '1' ORDER BY spname ASC");

    if (!$query) {
        return false;
    }

    $subProjectData = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $subProjectData[] = [
            'id'   => $row['id'],
            'name' => $row['spname']
        ];
    }

    return $subProjectData;
}

/**
 * Fetch dynamic beneficiary joins and cases based on subtype configuration.
 * Mandatory fields: $con
 * Returns an array with 'dynamicJoinSql' and 'beneficiaryCaseSql'
 */
function getDynamicBeneficiaryJoins($con)
{
    $subtypeResult = mysqli_query($con, "SELECT DISTINCT sub_type FROM fin_coll_stmt_map");

    if (!$subtypeResult) {
        throw new Exception("Subtype query failed: " . mysqli_error($con));
    }

    $dynamicJoins = [];
    $beneficiaryCases = [];
    $subTypeMap = getSubTypeMap();

    while ($subtypeRow = mysqli_fetch_assoc($subtypeResult)) {

        $subtypeId = (int)$subtypeRow['sub_type'];

        if (!isset($subTypeMap[$subtypeId])) {
            continue;
        }
        
        $tableName  = trim($subTypeMap[$subtypeId]['table']);
        $columnName = trim($subTypeMap[$subtypeId]['name']);

        if (empty($tableName) || empty($columnName)) {
            continue;
        }

        $tableAlias = "bene_" . $subtypeId;

        $dynamicJoins[] = "LEFT JOIN `$tableName` `$tableAlias` ON `$tableAlias`.`id` = x.`beneficiary_id`";

        $beneficiaryCases[] = "WHEN x.`sub_type` = '$subtypeId' THEN `$tableAlias`.`$columnName`";
    }

    return [
        'dynamicJoinSql' => implode(' ', $dynamicJoins),
        'beneficiaryCaseSql' => implode(' ', $beneficiaryCases)
    ];
}

/**
 *  * ------------------------------------------------------------------
 * getBankData()
 * ------------------------------------------------------------------
 * Used for the API Imported Bank Statement Page
 * 
 * Fetch dynamic beneficiary joins and cases based on subtype configuration.
 * Mandatory fields: $con
 * Returns an array with 'dynamicJoinSql' and 'beneficiaryCaseSql'
 */
function getBankData($con, $fetch)
{
    static $dateFormat = null;

    if ($dateFormat === null) $dateFormat = getdateformat($con);

    $accNo    = safe($fetch->acc_no);

    $txnDate  = formatDateTime($fetch->txn_date, $dateFormat . ' H:i:s');
    $pstdDate = formatDateTime($fetch->pstdDate, $dateFormat . ' H:i:s');
    $txnDesc  = safe($fetch->txn_desc);

    $txnId    = safe($fetch->txn_id);
    $chequeNo = safe($fetch->cheque_no);
    $txnType  = safe($fetch->txn_type_nm);

    $creditAmt  = safe($fetch->credit_amt);
    $debitAmt   = safe($fetch->debit_amt);
    $txnBalance = safe($fetch->txn_bal);

    return [
        'acc_no'     => $accNo,
        'txnDate'    => $txnDate,
        'pstdDate'   => $pstdDate,
        'txnDesc'    => $txnDesc,
        'txnId'      => $txnId,
        'chequeNo'   => $chequeNo,
        'txnType'    => $txnType,
        'creditAmt'  => $creditAmt,
        'debitAmt'   => $debitAmt,
        'txnBalance' => $txnBalance
    ];
}

/**
 * ------------------------------------------------------------------
 * getRowData()
 * ------------------------------------------------------------------
 * Used for the Pending Collection Statement page.
 *
 * Responsibilities:
 * - Formats and prepares row data for listing.
 * - Retrieves employee, department, and menu details.
 * - Determines current approval status and status details.
 * - Retrieves stage remarks.
 * - Checks the current approver for pending approval.
 * - Filters records for pending approval based on logged-in user.
 * - Returns all formatted values required for rendering the table.
 *
 * @param mysqli $con
 * @param object $fetch        Database row object
 * @param int    $session_id   Logged-in employee ID
 * @param bool   $isPending    Whether the current page is Pending
 * @param string $pageName     Current page name
 *
 * @return array|null          Formatted row data or null if not accessible
 */
function getRowDataPending($con, $fetch, $session_id, $isPending, $pageName = '', $pdf_excel = false)
{

    // ================= HISTORY TABLE =================
    $table         = 'fin_coll_stmt_map_hstry';
    $fieldname     = 'parent_id';
    $getfield      = 'sts_remark';
    $hstatus       = 'hstry_status';
    $getfield_id   = 'approve_by';
    $hstage        = 'hstry_stage';
    $group_id_name = 'group_id';

    // ================= MAIN TABLE ====================
    $tblid          = 'id';
    $maintable      = 'fin_coll_stmt_map';
    $maintbl_status = 'apv_status';
    $maintbl_stage  = 'stage';
    $request_amt    = 'txn_amt';

    static $empCache = [];
    static $deptCache = [];
    static $menuCache = [];
    static $dateFormat = null;

    if ($dateFormat === null) $dateFormat = getdateformat($con);

    $subTypeMap = getSubTypeMap();

    // ================= BASIC DATA ====================
    $req_no         = safe($fetch->req_no);
    $sub_type       = safe($subTypeMap[$fetch->sub_type]['type'] ?? '');
    $beneficiary_nm = safe($fetch->beneficiary_name);
    $account_num    = safe($fetch->account_num);

    $txn_date  = formatDateTime($fetch->txn_date, $dateFormat . ' H:i:s');
    $pstd_date = formatDateTime($fetch->pstd_date, $dateFormat . ' H:i:s');
    $txn_desc  = safe($fetch->txn_desc);

    $txn_id    = safe($fetch->txn_id);
    $cheque_no = safe($fetch->cheque_no);
    $txn_type  = safe($fetch->txn_type);

    $debit_amt   = safe($fetch->debit_amt);
    $credit_amt  = safe($fetch->credit_amt);
    $txn_balance = safe($fetch->txn_balance);

    $org_nm    = safe($fetch->organisation);
    $prj_nm    = safe($fetch->pname);
    $subprj_nm = safe($fetch->spname);

    $refid = $fetch->id;
    $empid = $fetch->created_by;

    // ================= EMPLOYEE CACHE =================
    if (!isset($empCache[$empid])) $empCache[$empid] = getAllemployeedetails($con, $empid) ?? 'Not Available';
    $created_by_name = $empCache[$empid];

    // ================= DEPT CACHE =====================
    if (!isset($deptCache[$empid])) $deptCache[$empid] = getdeptid($con, $empid);
    $deptid = $deptCache[$empid];

    // ================= MENU CACHE =====================
    $type = $fetch->type;

    if (!isset($menuCache[$type])) {
        $url = ($type == '1') ? "finance/bank_payment/bobbank/Collection/pending_statement.php" : "finance/bank_payment/bobbank/Collection/my_statement.php";
        $menuCache[$type] = getMenuById($con, $url);
    }

    $menuid = $menuCache[$type];

    $created_on = formatDateTime($fetch->created_on, $dateFormat . ' H:i:s');

    // ================= APPROVAL DATA ==================
    $stage_no = $fetch->stage;
    $stat     = $fetch->apv_status;

    $org_id    = $fetch->org_id;
    $prj_id    = $fetch->prj_id;
    $subprj_id = $fetch->subprj_id;

    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $hstatus);

    $where = "$fieldname='$refid' ORDER BY id DESC LIMIT 1";
    $groupid = getDbResult($con, $group_id_name, $table, $where);

    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $hstatus, $tblid, $refid, $hstage, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $hstatus);
    }
    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $hstage, $hstatus, $request_amt);

    // ================= APPROVER =======================
    $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $refid, $hstatus, $hstage, $getfield_id, $org_id, $group_id_name, $groupid);

    $approverarray = (strpos($approver, ',') !== false) ? array_map('trim', explode(',', $approver)) : [$approver];

    if (!$pdf_excel) {
        $colors = colorOptionsPagination($stat);
    }

    if ($isPending && !in_array($session_id, $approverarray)) return null;

    $returnData = [
        'req_no'       => $req_no,
        'sub_type'     => $sub_type,
        'beneficiary_nm' => $beneficiary_nm,
        'account_num'  => $account_num,
        'org_nm'       => $org_nm,
        'prj_nm'       => $prj_nm,
        'subprj_nm'    => $subprj_nm,
        'txn_date'     => $txn_date,
        'pstd_date'    => $pstd_date,
        'txn_desc'     => $txn_desc,
        'txn_id'       => $txn_id,
        'cheque_no'    => $cheque_no,
        'txn_type'     => $txn_type,
        'debit_amt'    => $debit_amt,
        'credit_amt'   => $credit_amt,
        'txn_balance'  => $txn_balance,
        'created_by'   => $created_by_name,
        'created_on'   => $created_on,
        'status'       => $status,
        'data'         => $data,
        'remark'       => $stageremark,
        'id'           => $refid,
        'pageName'     => $pageName
    ];

    if (!$pdf_excel) {
        $returnData['style'] = $colors['style'];
        $returnData['stage_clr'] = $colors['stage'];
    }

    return $returnData;
}

/**
 * ------------------------------------------------------------------
 * getRowDataAllMy()
 * ------------------------------------------------------------------
 * Used for My Collection Statement and All Collection Statement pages.
 *
 * Responsibilities:
 * - Formats and prepares row data for listing.
 * - Retrieves employee, department, and menu details.
 * - Determines current approval status and status details.
 * - Retrieves stage remarks.
 * - Returns additional values (empid, status, history status, etc.)
 *   required for Operations (View/Edit buttons).
 *
 * @param mysqli $con
 * @param object $fetch    Database row object
 *
 * @return array           Formatted row data
 */
function getRowDataAllMy($con, $fetch, $pdf_excel = false)
{

    // ================= HISTORY TABLE =================
    $table         = 'fin_coll_stmt_map_hstry';
    $fieldname     = 'parent_id';
    $getfield      = 'sts_remark';
    $hstatus       = 'hstry_status';
    $getfield_id   = 'approve_by';
    $hstage        = 'hstry_stage';
    $group_id_name = 'group_id';

    // ================= MAIN TABLE ====================
    $tblid          = 'id';
    $maintable      = 'fin_coll_stmt_map';
    $maintbl_status = 'apv_status';
    $maintbl_stage  = 'stage';
    $request_amt    = 'txn_amt';

    static $empCache   = [];
    static $deptCache  = [];
    static $menuCache  = [];
    static $dateFormat = null;

    if ($dateFormat === null) $dateFormat = getdateformat($con);

    $subTypeMap = getSubTypeMap();

    // ================= BASIC DATA ====================
    $req_no         = safe($fetch->req_no);
    $sub_type       = safe($subTypeMap[$fetch->sub_type]['type'] ?? '');
    $beneficiary_nm = safe($fetch->beneficiary_name);
    $account_num    = safe($fetch->account_num);

    $txn_date  = formatDateTime($fetch->txn_date, $dateFormat . ' H:i:s');
    $pstd_date = formatDateTime($fetch->pstd_date, $dateFormat . ' H:i:s');
    $txn_desc  = safe($fetch->txn_desc);

    $txn_id    = safe($fetch->txn_id);
    $cheque_no = safe($fetch->cheque_no);
    $txn_type  = safe($fetch->txn_type);

    $debit_amt   = safe($fetch->debit_amt);
    $credit_amt  = safe($fetch->credit_amt);
    $txn_balance = safe($fetch->txn_balance);

    $org_nm    = safe($fetch->organisation);
    $prj_nm    = safe($fetch->pname);
    $subprj_nm = safe($fetch->spname);

    $refid = $fetch->id;
    $empid = $fetch->created_by;

    // ================= EMPLOYEE CACHE =================
    if (!isset($empCache[$empid])) $empCache[$empid] = getAllemployeedetails($con, $empid) ?? 'Not Available';
    $created_by_name = $empCache[$empid];

    // ================= DEPT CACHE =====================
    if (!isset($deptCache[$empid])) $deptCache[$empid] = getdeptid($con, $empid);
    $deptid = $deptCache[$empid];

    // ================= MENU CACHE =====================
    $type = $fetch->type;

    if (!isset($menuCache[$type])) {
        $url = ($type == '1') ? "finance/bank_payment/bobbank/Collection/pending_statement.php" : "finance/bank_payment/bobbank/Collection/my_statement.php";
        $menuCache[$type] = getMenuById($con, $url);
    }

    $menuid = $menuCache[$type];

    $created_on = formatDateTime($fetch->created_on, $dateFormat . ' H:i:s');

    // ================= APPROVAL DATA ==================
    $stage_no = $fetch->stage;
    $stat     = $fetch->apv_status;

    $org_id    = $fetch->org_id;
    $prj_id    = $fetch->prj_id;
    $subprj_id = $fetch->subprj_id;

    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $hstatus);

    $where = "$fieldname='$refid' ORDER BY id DESC LIMIT 1";
    $groupid = getDbResult($con, $group_id_name, $table, $where);
    $hist_status = getDbResult($con, $hstatus, $table, $where);

    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $hstatus, $tblid, $refid, $hstage, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $hstatus);
    }

    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $hstage, $hstatus, $request_amt);

    if (!$pdf_excel) {
        $colors = colorOptionsPagination($stat);
    }

    $returnData = [
        'req_no'         => $req_no,
        'sub_type'       => $sub_type,
        'beneficiary_nm' => $beneficiary_nm,
        'account_num'    => $account_num,
        'org_nm'         => $org_nm,
        'prj_nm'         => $prj_nm,
        'subprj_nm'      => $subprj_nm,
        'txn_date'       => $txn_date,
        'pstd_date'      => $pstd_date,
        'txn_desc'       => $txn_desc,
        'txn_id'         => $txn_id,
        'cheque_no'      => $cheque_no,
        'txn_type'       => $txn_type,
        'debit_amt'      => $debit_amt,
        'credit_amt'     => $credit_amt,
        'txn_balance'    => $txn_balance,
        'created_by'     => $created_by_name,
        'created_on'     => $created_on,
        'status'         => $status,
        'data'           => $data,
        'remark'         => $stageremark,
        'id'             => $refid,
        'stat'           => $stat,
        'hist_status'    => $hist_status,
        'empid'          => $empid
    ];

    if (!$pdf_excel) {
        $returnData['style']     = $colors['style'];
        $returnData['stage_clr'] = $colors['stage'];
    }

    return $returnData;
}

/**
 * Undocumented function
 * Its solve the empty date like 0000-00-00 00:00:00 To Show Not Available
 * 0000-00-0 Show Not Available
 * if empty Show Not Available
 * @param [type] $datetime
 * @param [type] $format
 * @return string
 */
function formatDateTime($datetime, $format)
{
    if (empty($datetime) || $datetime === '0000-00-00 00:00:00' || $datetime === '0000-00-00') {
        return 'Not Available';
    }

    return date($format, strtotime($datetime));
}

/**
 * Get the user's IP address.
 * @return string The user's IP address.
 * its mainly used in approval process submit_view_approval on this page
 */
function getUserIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

//Its Check the file type and extension and return the file name after upload and compression
function processFile($file, $prefix, $uploadPath, $allowedExt, $allowedMime)
{
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt)) {
        throw new Exception("Invalid file extension");
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowedMime)) {
        throw new Exception("Invalid file type");
    }

    $fileName = uniqid($prefix, true) . '.' . $ext;
    $dest     = $uploadPath . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new Exception("File upload failed");
    }

    $compressed = compressFile($dest, $dest, $ext);
    if ($compressed === false) {
        unlink($dest);
        throw new Exception("File compression failed");
    }

    return basename($compressed);
}
// Compress image files (jpg, jpeg, png) and convert png to jpg
function compressFile(string $source, string $destination, string $ext): string
{
    $ext = strtolower($ext);

    if (!file_exists($source)) {
        throw new Exception("Source file does not exist.");
    }

    // Allow only supported image types
    $allowedTypes = ['jpg', 'jpeg', 'png'];

    if (!in_array($ext, $allowedTypes, true)) {
        return $source; // Skip non-image files
    }

    $info = @getimagesize($source);

    if ($info === false) {
        throw new Exception("Unable to read image information.");
    }

    if (!extension_loaded('gd')) {
        throw new Exception("GD extension is not enabled.");
    }

    if (!is_writable(dirname($destination))) {
        throw new Exception("Destination folder is not writable.");
    }

    $finalPath = $destination;

    switch ($info['mime']) {

        case 'image/jpeg':

            $image = @imagecreatefromjpeg($source);

            if ($image === false) {
                throw new Exception("Unable to create JPEG image.");
            }

            if (!imagejpeg($image, $destination, 70)) {
                imagedestroy($image);
                throw new Exception("Unable to save compressed JPEG image.");
            }

            imagedestroy($image);
            break;

        case 'image/png':

            $png = @imagecreatefrompng($source);

            if ($png === false) {
                throw new Exception("Unable to create PNG image.");
            }

            $width  = imagesx($png);
            $height = imagesy($png);

            $bg = imagecreatetruecolor($width, $height);

            if ($bg === false) {
                imagedestroy($png);
                throw new Exception("Unable to create image canvas.");
            }

            // White background
            $white = imagecolorallocate($bg, 255, 255, 255);
            imagefill($bg, 0, 0, $white);

            imagecopy($bg, $png, 0, 0, 0, 0, $width, $height);

            $finalPath = preg_replace('/\.png$/i', '.jpg', $destination);

            if (!imagejpeg($bg, $finalPath, 70)) {
                imagedestroy($png);
                imagedestroy($bg);
                throw new Exception("Unable to save converted JPG image.");
            }

            imagedestroy($png);
            imagedestroy($bg);

            if (file_exists($source)) {
                unlink($source);
            }

            break;

        default:
            throw new Exception("Unsupported image MIME type: " . $info['mime']);
    }

    if (!file_exists($finalPath)) {
        throw new Exception("Compressed file was not created.");
    }

    return $finalPath;
}

// For Wrapping The Values In List
function customWrap($text, $limit = 15)
{
    $text  = strip_tags($text);
    $words = explode(' ', $text);
    $lines       = [];
    $currentLine = '';
    foreach ($words as $word) {
        if (strlen($currentLine . ' ' . $word) > $limit) {
            if (!empty($currentLine)) {
                $lines[] = trim($currentLine);
            }
            $currentLine = $word;
        } else {
            $currentLine .= ' ' . $word;
        }
    }
    if (!empty($currentLine)) {
        $lines[] = trim($currentLine);
    }

    return implode('<br>', $lines);
}
