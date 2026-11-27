<?php
include("../../../config.php");
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if(isset($_POST['othrhead'])) {
    $othrhead = $_POST['othrhead'];

    $sql = mysqli_query($con, "SELECT id, lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$othrhead'");
    $res = mysqli_fetch_object($sql);

    if (!$res) {
        echo "<option value=''>Invalid Head</option>";
        exit;
    }

    $lnkwith = $res->lnkwith; 
    $col_nm  = $res->col_nm;

    echo "<option value=''>--- Pick A Creditor Name ---</option>";

    if ($lnkwith === 'mstr_emp') {
        $qury = mysqli_query($con, "SELECT id, $col_nm FROM `$lnkwith` WHERE status='1' ORDER BY $col_nm ASC");
    }elseif ($lnkwith === 'prj_optr_master') {
        $qury = mysqli_query($con, "SELECT id, $col_nm FROM `$lnkwith` WHERE status='1'");
    } else{
       $qury = mysqli_query($con, "SELECT id, $col_nm FROM `$lnkwith` WHERE group_subtype='$othrhead'");
    }
    

    while ($row = mysqli_fetch_object($qury)) {
        $formatted = getpartynmFromotherhead($con, $othrhead, $row->id);
        if ($formatted === false || trim($formatted) === '') {
            continue;
        }
        $displayText = htmlspecialchars($formatted, ENT_QUOTES, 'UTF-8');
        echo "<option value='{$row->id}'>{$displayText}</option>";
    }
}
?>

<?php
//get employee deatils from id 
function getpattyemployeedetails($con, $employeeid)
{

    $empldetails = mysqli_query($con, "SELECT x.id AS empID,x.position as desig, y.fullname AS name,d.dept_name,x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '" . $employeeid . "' UNION SELECT x.id AS empID,x.position as desig, x.emp_name AS name,d.dept_name,x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '" . $employeeid . "'");
    $empcount = mysqli_num_rows($empldetails);
    if ($empcount > 0) {
        $employeealldetails = mysqli_fetch_object($empldetails);
        $employeedetails = $employeealldetails->name . "(" . $employeealldetails->dept_name . "," . $employeealldetails->employee_id . "," . $employeealldetails->desig . ")";
        return $employeedetails;
    } else {
        $employeedetails = 'Not Available';
        return $employeedetails;
    }
}

function getpartynmFromotherhead($con, $othrhead, $particular) {

    // Step 1: Fetch the lnkwith and col_nm
    $subtype_query = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype 
        WHERE id = '$othrhead'");
    $subtype = mysqli_fetch_object($subtype_query);

    if (!$subtype) {
        return 'Subtype not found';
    }

    $lnkwith = $subtype->lnkwith;
    $col_nm  = $subtype->col_nm;

    $status_where = " AND status='1'";
    switch ($lnkwith) {

        case 'mstr_supplier':
            $status_where .= " AND sup_status='1'";
            break;

        case 'mstr_vendor':
            $status_where .= " AND vendor_status='1'";
            break;

        case 'mstr_transport':
            $status_where .= " AND tport_status='1'";
            break;

        case 'mstr_creditor':
            $status_where .= " AND cred_status='1'";
            break;

        case 'prj_optr_master':
            $status_where .= " AND approvalstatus='1'";
            break;
    }

    // Special case: prj_optr_master
    if ($lnkwith === 'prj_optr_master') {
        $query = mysqli_query($con, "SELECT id, `$col_nm` AS name FROM `$lnkwith`
            WHERE id = '$particular' $status_where");
        if ($row = mysqli_fetch_assoc($query)) {
            return $row['name'];
        } else {
            return false;
        }
    }

    // Step 2: Special case: fin_gst_slab
    if ($lnkwith === 'fin_gst_slab') {
        $query = mysqli_query($con, "SELECT id, `$col_nm` FROM `$lnkwith` 
            WHERE status = '1' AND id = '$particular'");

        if ($row = mysqli_fetch_assoc($query)) {
            return htmlspecialchars($row[$col_nm]);
        } else {
            return 'No record found in fin_gst_slab';
        }
    }

    // Step 3: Special case: mstr_emp
    if ($lnkwith === 'mstr_emp') {
        return getpattyemployeedetails($con, $particular); // Assuming it returns a string
    }

    // Step 4: Find PAN, TAN, and TIN columns
    $pan_col = '';
    $tan_col = '';
    $tin_col = '';

    $columns = mysqli_query($con, "SHOW COLUMNS FROM `$lnkwith`");
    while ($col = mysqli_fetch_assoc($columns)) {
        $colname = strtolower($col['Field']);
        if (in_array($colname, ['pan', 'supplier_pan', 'vendor_pan']) && !$pan_col) {
            $pan_col = $col['Field'];
        }
        if (in_array($colname, ['tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan']) && !$tan_col) {
            $tan_col = $col['Field'];
        }
        if (in_array($colname, ['gstin', 'sup_tin_no', 'tin_no']) && !$tin_col) {
            $tin_col = $col['Field'];
        }
    }

    if (!$pan_col) $pan_col = '';
    if (!$tan_col) $tan_col = '';
    if (!$tin_col) $tin_col = '';

    $where = "";
    $ids_query = mysqli_query($con, "SELECT id FROM fin_grouping_subtype WHERE col_nm LIKE '%$col_nm%'");
    
    $ids = [];
    while ($id_row = mysqli_fetch_assoc($ids_query)) {
        $ids[] = $id_row['id'];
    }
    if ($lnkwith !== 'prj_optr_master' && !empty($ids) &&
        in_array($othrhead, $ids)
    ) {
        $where = "AND group_subtype = '$othrhead'";
    }
  
    // Step 5: Final query to fetch party data
    $query = mysqli_query($con, "SELECT id, `$col_nm` AS name, 
               `$pan_col` AS pan, `$tan_col` AS tan, `$tin_col` AS tin,
               pan_or_tan_prefer, supplyplace, bilphone, dprtmnt 
        FROM `$lnkwith` 
        WHERE status = '1' AND id = '$particular' $status_where $where
    ");

    if ($row = mysqli_fetch_assoc($query)) {
        $state = '';
        if (!empty($row['supplyplace'])) {
            $state_id = mysqli_real_escape_string($con, $row['supplyplace']);
            $state_query = mysqli_query($con, "SELECT sname FROM prj_state WHERE id = '$state_id'");
            if ($state_row = mysqli_fetch_object($state_query)) {
                $state = $state_row->sname;
            }
        }

        // Safely handle missing fields
        $pan  = $row['pan'];
        $tan  = $row['tan'];
        $tin  = $row['tin'];
        $phone = $row['bilphone'];
        $dept  = $row['dprtmnt'];

        // Build labeled output string
        $details = [];
        $details[] = "PAN: " . $pan;
        $details[] = "TAN: " . $tan;
        $details[] = "TIN: " . $tin;
        $details[] = "STATE: " . $state;
        $details[] = "PHONE: " . $phone;
        $details[] = "DEPT: " . $dept;

        // Combine formatted output
        return $row['name'] . " (" . implode(", ", $details) . ")";
    } else {
        return false;
    }
}
?>
<?php

if (isset($_POST['project_id']) && $_POST['project_id'] !== '') {

    $project_id = mysqli_real_escape_string($con, $_POST['project_id']);
    $subqry = mysqli_query($con,"SELECT id, spname   FROM prj_subproject   WHERE pid='$project_id' AND status='1'");

    if (mysqli_num_rows($subqry) > 0) {
        echo "<option value=''>--- Pick Sub Project ---</option>";
        while ($row = mysqli_fetch_assoc($subqry)) {
            echo "<option value='{$row['id']}'>"
                . htmlspecialchars($row['spname'], ENT_QUOTES)
                . "</option>";
        }
    } else {
        echo "<option value=''>No Sub Project Found</option>";
    }
    exit; 
}

/* ================= FETCH ACCOUNT DETAILS ================= */

if (isset($_POST['account_id'])) {

    $account_id = mysqli_real_escape_string($con, $_POST['account_id']);
    $qry = mysqli_query($con, "SELECT pc.acc_number,pc.prj_id,pc.subprj_id,pc.org_id,po.organisation,pc.acc_name,pc.oper_nm,pc.bank_branch,pc.acc_type,pca.max_limit,pca.acc_operator
            FROM fin_patty_cash pc
            LEFT JOIN fin_patty_cash_approval pca  ON pca.patty_id = pc.id
            LEFT JOIN prj_organisation po ON po.id = pc.org_id
            WHERE 
                pc.acc_number = '$account_id'
                AND pca.appr_status = '1'  
                ORDER BY pca.act_time DESC LIMIT 1");
    if ($qry && mysqli_num_rows($qry) > 0) {

        $row = mysqli_fetch_assoc($qry);

         /* ================= ACCOUNT TYPE TEXT ================= */
        $acc_type_text = '';
        if ($row['acc_type'] == 1) {
            $acc_type_text = 'Bank';
        } elseif ($row['acc_type'] == 2) {
            $acc_type_text = 'Working Capital';
        }

        /* ================= OPERATOR FULL NAME ================= */
        $operator_name = '';
        if (!empty($row['acc_operator'])) {
            $operatorIds = explode(',', $row['acc_operator']);
            $operatorList = [];
            foreach ($operatorIds as $index => $empId) {
                $empId = trim($empId);
                if (!empty($empId)) {
                    $empDetails = getAllemployeedetails($con, $empId);
                    if (!empty($empDetails)) {
                        $operatorList[] = ($index + 1) . '. ' . strip_tags($empDetails);
                    }
                }
            }
            $operator_name = implode("\n", $operatorList);
        }
        ///=========================================
        $oper_name = '';
        if (!empty($row['oper_nm'])) {
            $operIds = explode(',', $row['oper_nm']);
            $operList = [];
            foreach ($operIds as $index => $empId) {
                $empId = trim($empId);
                if (!empty($empId)) {
                    $empDetails = getAllemployeedetails($con, $empId);

                    if (!empty($empDetails)) {
                        $operList[] = ($index + 1) . '. ' . strip_tags($empDetails);
                    }
                }
            }
            $oper_name = implode("\n", $operList);
        }
        //=================================================

        echo json_encode([
            "status"            => "success",
            "acc_name"          => $row['acc_name'],
            "bank_branch"       => $row['bank_branch'],
            "acc_type"          => $acc_type_text,
            "max_limit"         => $row['max_limit'],
            "acc_operator"      => $operator_name,
            "oper_name"         => $oper_name,
            "acc_operator_id"   => $row['acc_operator'] ,
            "oper_nm_id"           => $row['oper_nm'] ,
            "org_id"            => $row['org_id'] ,                                  
            "organisation"      => $row['organisation'] ,
            "available_balance_for_validation" => $available_balance_for_validation
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Account not found"
        ]);
    }
    exit;
}


/* ================= UTR UNIQUE CHECK ================= */
if (isset($_POST['utr_no'])) {

    $utr = mysqli_real_escape_string($con, $_POST['utr_no']);
    $id  = isset($_POST['id']) ? intval($_POST['id']) : 0;

    $sql = "SELECT id 
            FROM fin_patty_cash_request 
            WHERE utr_no = '$utr'";

    // For EDIT only
    if ($id > 0) {
        $sql .= " AND id != '$id'";
    }

    $sql .= " LIMIT 1";
    $chk = mysqli_query($con, $sql);

    if (mysqli_num_rows($chk) > 0) {
        echo json_encode([
            'exists'  => true,
            'message' => 'UTR number already exists for another request'
        ]);
    } else {
        echo json_encode([
            'exists' => false
        ]);
    }
    exit;
}

// Get Employee Organization
if (isset($_POST['emp_id'])) {
    $emp_id = mysqli_real_escape_string($con, $_POST['emp_id']);
    $sql = mysqli_query($con, "SELECT org_nm 
        FROM hr_employee_service_register WHERE emp_name = '$emp_id' LIMIT 1");

    if (mysqli_num_rows($sql) > 0) {
        $row = mysqli_fetch_assoc($sql);
        echo $row['org_nm'];
    } else {
        echo "";
    }
    exit;
}

?>