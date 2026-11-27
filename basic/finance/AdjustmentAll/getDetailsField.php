<?php
require_once('../../auth.php');
require_once('../../config.php');


$action = $_REQUEST['action'];

function getGroupingSubtypeName($con, $ityp, $nameId)
{
    $ityp   = (int)$ityp;
    $nameId = (int)$nameId;

    if ($ityp <= 0 || $nameId <= 0) {
        return '';
    }

    // Get linked table and name column
    $subtypeQuery = mysqli_query(
        $con,
        "SELECT lnkwith, col_nm   FROM fin_grouping_subtype   WHERE id = '$ityp'  LIMIT 1"
    );

    if (!$subtypeQuery || mysqli_num_rows($subtypeQuery) == 0) {
        return '';
    }

    $subtype = mysqli_fetch_assoc($subtypeQuery);

    $lnkwith = $subtype['lnkwith'] ?? '';
    $col_nm  = $subtype['col_nm'] ?? '';

    if ($lnkwith == '' || $col_nm == '') {
        return '';
    }

    /*
     * GST Slab
     */
    if ($lnkwith === 'fin_gst_slab') {

        $query = mysqli_query(
            $con,
            "SELECT `$col_nm` 
             FROM `$lnkwith` 
             WHERE id = '$nameId' 
             AND status = '1'
             LIMIT 1"
        );

        if ($query && $row = mysqli_fetch_assoc($query)) {
            return htmlspecialchars($row[$col_nm] ?? '');
        }

        return '';
    }

    /*
     * Employee
     */
    if ($lnkwith === 'mstr_emp') {

        $empQuery = "
            SELECT 
                x.position,
                x.employee_id,
                y.id,
                y.fullname AS name,
                d.dept_name 
            FROM hr_employee_service_register x 
            JOIN mstr_emp y ON x.emp_name = y.id 
            JOIN hr_department d ON x.department_id = d.id 
            WHERE x.ref_id = 0 
                AND y.status = '1' 
                AND y.id = '$nameId'
                AND NOT EXISTS (
                    SELECT emp, acc_clearance_status
                    FROM fin_fnf f
                    WHERE f.emp = y.id
                        AND f.acc_clearance_status IS NOT NULL
                        AND f.acc_clearance_status <> ''
                )

            UNION 

            SELECT 
                x.position,
                x.employee_id,
                y.id,
                y.fullname AS name,
                d.dept_name 
            FROM hr_employee_service_register x 
            JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
            JOIN hr_department d ON x.department_id = d.id 
            WHERE x.ref_id <> 0 
                AND y.status = '1'
                AND y.id = '$nameId'
                AND NOT EXISTS (
                    SELECT emp, acc_clearance_status
                    FROM fin_fnf f
                    WHERE f.emp = y.id
                        AND f.acc_clearance_status IS NOT NULL
                        AND f.acc_clearance_status <> ''
                )
            LIMIT 1
        ";

        $query = mysqli_query($con, $empQuery);

        if ($query && $row = mysqli_fetch_assoc($query)) {

            $fullname    = htmlspecialchars($row['name'] ?? '');
            $position    = htmlspecialchars($row['position'] ?? '');
            $employee_id = htmlspecialchars($row['employee_id'] ?? '');
            $dept_name   = htmlspecialchars($row['dept_name'] ?? '');

            if ($fullname != '') {
                return "$fullname - $position, ($employee_id), ($dept_name)";
            }
        }

        return '';
    }

    /*
     * Other linked tables
     */

    // Find PAN / TAN / TIN columns
    $pan_col = '';
    $tan_col = '';
    $tin_col = '';

    $result = mysqli_query($con, "SHOW COLUMNS FROM `$lnkwith`");

    if ($result) {
        while ($col = mysqli_fetch_assoc($result)) {

            $colname = strtolower($col['Field']);

            if (
                in_array($colname, ['pan', 'supplier_pan', 'vendor_pan'])
                && !$pan_col
            ) {
                $pan_col = $col['Field'];
            }

            if (
                in_array($colname, ['tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan'])
                && !$tan_col
            ) {
                $tan_col = $col['Field'];
            }

            if (
                in_array($colname, ['gstin', 'sup_tin_no', 'tin_no'])
                && !$tin_col
            ) {
                $tin_col = $col['Field'];
            }
        }
    }

    /*
     * If the table doesn't have PAN/TAN,
     * we can still return the main name column.
     */
    if (!$pan_col || !$tan_col || !$tin_col) {

        $query = mysqli_query(
            $con,
            "SELECT `$col_nm`
             FROM `$lnkwith`
             WHERE id = '$nameId'
             LIMIT 1"
        );

        if ($query && $row = mysqli_fetch_assoc($query)) {
            return htmlspecialchars($row[$col_nm] ?? '');
        }

        return '';
    }

    /*
     * Get status column according to table
     */
    $statusCondition = '';

    if ($lnkwith === 'prj_vendor') {
        $statusCondition = "AND vendor_status = '1'";
    } elseif ($lnkwith === 'prj_supplier') {
        $statusCondition = "AND sup_status = '1'";
    } elseif ($lnkwith === 'prj_transport') {
        $statusCondition = "AND tport_status = '1'";
    } elseif ($lnkwith === 'fin_customers') {
        $statusCondition = "AND cust_status = '1'";
    } elseif ($lnkwith === 'prj_creditor') {
        $statusCondition = "AND cred_status = '1'";
    }

    /*
     * Get individual record
     */
    $query = mysqli_query(
        $con,
        "SELECT 
            `$col_nm`,
            `$pan_col` AS pan,
            `$tan_col` AS tan,
            `$tin_col` AS tin,
            pan_or_tan_prefer,
            supplyplace,
            bilphone,
            dprtmnt
         FROM `$lnkwith`
         WHERE id = '$nameId'
            AND status = '1'
            $statusCondition
         LIMIT 1"
    );

    if (!$query || mysqli_num_rows($query) == 0) {
        return '';
    }

    $row = mysqli_fetch_assoc($query);

    $partyName = htmlspecialchars($row[$col_nm] ?? '');

    $panTan = '';

    if (($row['pan_or_tan_prefer'] ?? 0) == 0) {
        $panTan = $row['pan'] ?? '';
    } else {
        $panTan = $row['tan'] ?? '';
    }

    $panTan = htmlspecialchars($panTan);
    $tin     = htmlspecialchars($row['tin'] ?? '');
    $phone   = htmlspecialchars($row['bilphone'] ?? '');
    $dept    = htmlspecialchars($row['dprtmnt'] ?? '');

    /*
     * Get State Name
     */
    $state = '';

    $state_id = (int)($row['supplyplace'] ?? 0);

    if ($state_id > 0) {

        $stateQuery = mysqli_query(
            $con,
            "SELECT sname
             FROM prj_state
             WHERE id = '$state_id'
             LIMIT 1"
        );

        if ($stateQuery && $stateRow = mysqli_fetch_assoc($stateQuery)) {
            $state = htmlspecialchars($stateRow['sname'] ?? '');
        }
    }

    return "$partyName (PAN: $panTan / TIN: $tin / State: $state / Phone: $phone / Dept: $dept)";
}



if (isset($_REQUEST['ityp']) || $action == "getnm") {
    $ityp = $_REQUEST['ityp'];
    $res = mysqli_fetch_object(mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$ityp'"));

    $lnkwith = $res->lnkwith ?? '';
    $col_nm = $res->col_nm ?? '';

    if ($lnkwith === 'fin_gst_slab') {
        $query = mysqli_query($con, "SELECT id, `$col_nm` FROM `$lnkwith` WHERE status = '1'");
        echo '<select name="nm[]" id="nm" class="form-control select2">';
        echo '<option value="">-- Select type Name --</option>';
        while ($row = mysqli_fetch_assoc($query)) {
            $partyName = htmlspecialchars($row[$col_nm]);
            echo "<option value='{$row['id']}'>$partyName</option>";
        }
        echo '</select>';
        exit;
    } else if ($lnkwith === 'mstr_emp') { ?>
        <select name="nm[]" id="nm" class="form-control select2">
            <option value=""> Select type Name </option>
            <?php
            $empQuery = "
                SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name 
                FROM hr_employee_service_register x 
                JOIN mstr_emp y ON x.emp_name = y.id 
                JOIN hr_department d ON x.department_id = d.id 
                WHERE x.ref_id = 0 AND y.status = '1' AND NOT EXISTS (
                SELECT emp, acc_clearance_status
                FROM fin_fnf f
                WHERE f.emp = y.id
                AND f.acc_clearance_status IS NOT NULL
                AND f.acc_clearance_status <> '')
                UNION 
                SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name 
                FROM hr_employee_service_register x 
                JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
                JOIN hr_department d ON x.department_id = d.id 
                WHERE x.ref_id <> 0 AND y.status = '1' AND NOT EXISTS (
                SELECT emp, acc_clearance_status
                FROM fin_fnf f
                WHERE f.emp = y.id
                AND f.acc_clearance_status IS NOT NULL
                AND f.acc_clearance_status <> '') 
                ORDER BY id ASC";

            $sqs = mysqli_query($con, $empQuery);
            while ($rsm = mysqli_fetch_assoc($sqs)) {
                $idds = $rsm['id'];
                $fullname = $rsm['name'];
                $position = $rsm['position'];
                $dept_name = $rsm['dept_name'];
                $employee_id = $rsm['employee_id'];

                if ($fullname != '') {
                    echo "<option value=\"$idds\">$fullname - $position, ($employee_id), ($dept_name)</option>";
                }
            }
            ?>
        </select>
    <?php
    } else {
    ?>
        <select name="nm[]" id="nm" class="form-control select2">
            <option value=""> Select type Name </option>
            <?php
            if ($col_nm != '') {
                $pan_col = $tan_col = $tin_col = '';

                $result = mysqli_query($con, "SHOW COLUMNS FROM `$lnkwith`");
                while ($col = mysqli_fetch_assoc($result)) {
                    $colname = strtolower($col['Field']);
                    if (in_array($colname, ['pan', 'supplier_pan', 'vendor_pan']) && !$pan_col) $pan_col = $col['Field'];
                    if (in_array($colname, ['tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan']) && !$tan_col) $tan_col = $col['Field'];
                    if (in_array($colname, ['gstin', 'sup_tin_no', 'tin_no']) && !$tin_col) $tin_col = $col['Field'];
                }

                if (!$pan_col || !$tan_col) {
                    echo '<option value="">PAN/TAN columns not found</option>';
                    exit;
                }

                $ids = [];
                $ids_query = mysqli_query($con, "SELECT id FROM fin_grouping_subtype WHERE col_nm LIKE '%$companynm%'");
                while ($id_row = mysqli_fetch_assoc($ids_query)) {
                    $ids[] = $id_row['id'];
                }

                $where = (!empty($ids) && in_array($othrhead, $ids)) ? "AND group_subtype = '$othrhead'" : "";

                if($lnkwith == 'prj_vendor') $statusColnm = 'vendor_status = "1" ' ;
                if($lnkwith == 'prj_supplier') $statusColnm = 'sup_status = "1" ' ;
                if($lnkwith == 'prj_transport') $statusColnm = 'tport_status = "1" ' ;
                if($lnkwith == 'fin_customers') $statusColnm = 'cust_status = "1" ' ;
                if($lnkwith == 'prj_creditor') $statusColnm = 'cred_status = "1" ' ;
                
                
                $query = mysqli_query($con, "
                    SELECT id, `$col_nm`, `$pan_col` AS pan, `$tan_col` AS tan, 
                           `$tin_col` AS tin, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt 
                    FROM `$lnkwith` 
                    WHERE $statusColnm AND  status = '1'  $where
                ");

                while ($row = mysqli_fetch_assoc($query)) {
                    $partyName = htmlspecialchars($row[$col_nm]);
                    $pan = $row['pan_or_tan_prefer'] == 0 ? $row['pan'] : $row['tan'];
                    $tin = htmlspecialchars($row['tin']);

                    $state = '';
                    $state_id = mysqli_real_escape_string($con, $row['supplyplace']);
                    $state_query = mysqli_query($con, "SELECT sname FROM prj_state WHERE id = '$state_id'");
                    if ($state_row = mysqli_fetch_object($state_query)) {
                        $state = $state_row->sname;
                    }

                    $phone = htmlspecialchars($row['bilphone']);
                    $dept  = htmlspecialchars($row['dprtmnt']);

                    $label = "$partyName (PAN: $pan / TIN: $tin / State: $state / Phone: $phone / Dept: $dept)";
                    echo "<option value=\"{$row['id']}\">$label</option>";
                }
            } else {
                echo "<option value='0'>NA</option>";
            }
            ?>
        </select>
<?php
    }
} else if ($action == "show_prjdtls") {     ///get project
    $headnm = $_POST['headnm'];
    $orgns = $_POST['orgns'];

    $get_clientnm = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `status`='1' AND group_subtype='12' AND id='$headnm' ORDER BY `companynm` ASC");
    $ftch_clnt = mysqli_fetch_object($get_clientnm);
    $clnt_nm = $ftch_clnt->companynm;

    $get_clntprj = mysqli_query($con, "SELECT * from (SELECT prj.id AS prjid,prj.pname AS prj_nm, clnt.prj_id FROM `resco_add_client` clnt LEFT JOIN `prj_project` prj ON (clnt.`prj_id`= prj.id AND prj.ptype='RESCO') WHERE clnt.apval_status IN ('1') AND prj.ptype_org='$orgns' AND clnt.client_id='$headnm' UNION ALL SELECT prj.id AS prjid,prj.pname AS prj_nm, prj_or.project_name FROM `prj_order` prj_or  LEFT JOIN `prj_project` prj ON prj_or.project_name=prj.id  WHERE prj.ptype='RESCO' AND prj.ptype_org='$orgns' AND (prj_or.client_name='$clnt_nm' OR prj_or.client_name='$headnm') AND (prj_or.first_stage_aprrove='2' AND prj_or.sec_stage_approve='1') ) AS result GROUP BY prjid ORDER BY prj_nm ASC");

    if ($get_clntprj->num_rows > 0) {
        echo "<option value=''>--Select Project--</option>";

        while ($ftchprj = mysqli_fetch_object($get_clntprj)) {

            echo '<option value="' . $ftchprj->prjid . '">' . $ftchprj->prj_nm . '</option>';
        }
    } else {

        echo "<option value=''>Data Not Available</option>";
    }
} else if ($action == "show_subprjdtls") { ///get sub project
    $client_id = $_POST['client_id'];
    $project_id = $_POST['project_id'];
    $get_clntprj = '';
    $get_clientnm = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `status`='1' AND group_subtype='12' AND id='$client_id' ORDER BY `companynm` ASC");
    $ftch_clnt = mysqli_fetch_object($get_clientnm);
    $clnt_nm = $ftch_clnt->companynm;

    $get_clntprj = mysqli_query($con, "SELECT * from (SELECT subprj.id AS subprjid,subprj.spname AS sub_prjname,clnt.subprj_id FROM `resco_add_client` clnt 
        	LEFT JOIN `prj_subproject` subprj ON clnt.`subprj_id`= subprj.id 
        	WHERE clnt.client_id='$client_id' AND clnt.prj_id='$project_id' AND clnt.apval_status='1'
            UNION ALL  SELECT subprj.id AS subprjid,subprj.spname AS sub_prjname, prjor_dtls.sp_name FROM `prj_order` prj_or 
            LEFT JOIN `prj_order_details` prjor_dtls ON prj_or.unique_id=prjor_dtls.unique_id 
            LEFT JOIN `prj_subproject` subprj ON prjor_dtls.`sp_name`=subprj.id 
            WHERE prj_or.project_name='$project_id' AND (prj_or.client_name='$clnt_nm' OR prj_or.client_name='$client_id' AND (prj_or.first_stage_aprrove='1' AND prj_or.sec_stage_approve='1'))) AS result ORDER BY sub_prjname ASC");

    if (mysqli_num_rows($get_clntprj) > 0) {
        echo "<option value=''>--Select Sub Project--</option>";

        while ($ftchprj = mysqli_fetch_object($get_clntprj)) {

            echo '<option value="' . $ftchprj->subprjid . '">' . $ftchprj->sub_prjname    . '</option>';
        }
    } else {

        echo "<option value=''>Data Not Available</option>";
    }
} else if ($action == "show_unitdtls") {  ///get Unit Name
    $project_id = $_POST['project_id'];
    $subprj_id = $_POST['subprj_id'];

    $get_untdtls = mysqli_query($con, "SELECT `id`, `unitname` FROM `resco_unitbill` WHERE `proj`='$project_id' AND `subpr_name`='$subprj_id' AND `approval1st_status`='1' AND `approval2nd_status`='1' ORDER by unitname ASC");
    if ($get_untdtls->num_rows > 0) {
        echo "<option value=''>--Select UNIT Name--</option>";

        while ($ftch_untdtls = mysqli_fetch_object($get_untdtls)) {

            echo '<option value="' . $ftch_untdtls->id . '">' . $ftch_untdtls->unitname . '</option>';
        }
    } else {

        echo "<option value=''>Data Not Available</option>";
    }
} else if ($action == "getProjectList") {     ///get project
    $orgs = $_POST['orgs'];
    $get_clntprj = mysqli_query($con, "SELECT id, pname FROM prj_project WHERE status='1' AND id != '0' AND  (ptype_org='$orgs' OR ptype='Corporate')");

    if ($get_clntprj->num_rows > 0) {
        echo "<option value=''>--Select Project--</option>";

        while ($ftchprj = mysqli_fetch_object($get_clntprj)) {

            echo '<option value="' . $ftchprj->id . '">' . $ftchprj->pname . '</option>';
        }
    } else {

        echo "<option value=''>Data Not Available</option>";
    }
} else if ($action == "getSubProjectList") {     ///get project
    $orgs = $_POST['orgs'];
    $prjId = $_POST['prjId'];
    $get_clntprj = mysqli_query($con, "SELECT id, spname FROM prj_subproject WHERE  pid='$prjId' AND id != '0' AND status='1'");

    if ($get_clntprj->num_rows > 0) {
        echo "<option value=''>--Select Project--</option>";

        while ($ftchprj = mysqli_fetch_object($get_clntprj)) {

            echo '<option value="' . $ftchprj->id . '">' . $ftchprj->spname . '</option>';
        }
    } else {

        echo "<option value=''>Data Not Available</option>";
    }
}
