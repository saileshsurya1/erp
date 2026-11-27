<?php
require_once('../../config.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if ((isset($_POST['supplier_id']) || isset($_POST['vendor_id']) || isset($_POST['orgNameId'])) && ($_POST['action'] == 'getProject')) {

    $supplier_id = isset($_POST['supplier_id']) ? intval($_POST['supplier_id']) : '';
    $vendor_id   = isset($_POST['vendor_id']) ? intval($_POST['vendor_id']) : '';
    $orgNameId   = isset($_POST['orgNameId']) ? intval($_POST['orgNameId']) : '';

    if ($supplier_id != '') {
        $query = mysqli_query($con, "SELECT x.prj_id AS id, y.pname  FROM prj_po_order x INNER JOIN prj_project y ON x.prj_id = y.id WHERE x.status = '1' AND x.supl_name = '$supplier_id' AND y.status='1' GROUP BY y.id  ORDER BY y.pname ASC ");
    } else if ($vendor_id != '') {
        $query = mysqli_query($con, "SELECT y.pname, y.id  FROM prj_joborder_req x INNER JOIN prj_project y ON x.proj_id = y.id WHERE x.vendor = '$vendor_id' AND y.status='1' GROUP BY y.id  ORDER BY y.pname ASC ");
    } else if ($orgNameId != '') {
        $query = mysqli_query($con, "SELECT pname,id FROM `prj_project` WHERE ptype_org='$orgNameId' ORDER BY pname ASC ");
    }
    $projects = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $projects[] = [
            'id' => $row['id'],
            'pname' => $row['pname']
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($projects);
    exit;
}
if ((isset($_POST['supplier_id']) || isset($_POST['vendor_id']) || isset($_POST['orgNameId'])) && ($_POST['action'] == 'getSubproject')) {
    $supplier_id = isset($_POST['supplier_id']) ? intval($_POST['supplier_id']) : '';
    $vendor_id   = isset($_POST['vendor_id']) ? intval($_POST['vendor_id']) : ''; // not Used hear
    $orgNameId   = isset($_POST['orgNameId']) ? intval($_POST['orgNameId']) : ''; // Not used hear
    $project_id = intval($_POST['project_id']);

    #As in prj_subproject this table only present for project id filter so while fetching for vendor and other only presnet there project id  filter in [Else] block
    $Sbprojects = [];

    if ($supplier_id != '') {
        $query = mysqli_query($con, "SELECT x.sp_id as id,y.`spname` FROM `prj_po_order` x,`prj_subproject` y WHERE x.`status`='1' AND x.`sp_id`=y.`id` AND x.`supl_name`='$supplier_id' AND x.prj_id='$project_id' AND y.status='1' GROUP BY y.`id` ORDER BY y.spname ASC");
    } else {
        $query = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE pid = '$project_id' AND status='1' ORDER BY spname ASC");
    }

    while ($row = mysqli_fetch_assoc($query)) {
        $Sbprojects[] = [
            'id' => $row['id'],
            'spname' => $row['spname']
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($Sbprojects);
    exit;
}
if (isset($_POST['action']) && $_POST['action'] === 'getPOList') {
    $supplier_id = intval($_POST['supplier_id']);
    $project_id = intval($_POST['project_id']);
    $Sbproject_id = intval($_POST['Sbproject_id']);
    $data = [];

    $query = mysqli_query($con, "SELECT po_no FROM `prj_po_order` WHERE `status`='1' AND `po_acceptance_status` = '1' AND `prj_id`='$project_id' AND sp_id='$Sbproject_id' AND `supl_name`='$supplier_id'");

    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = [
            'id' => $row['po_no'],
            'po_number' => $row['po_no']
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
if (isset($_POST['action']) && $_POST['action'] === 'getJOList') {
    $vendor_id = intval($_POST['vendor_id']);
    $project_id = intval($_POST['project_id']);
    $Sbproject_id = intval($_POST['Sbproject_id']);
    $data = [];

    $query = mysqli_query($con, "SELECT a.jon FROM `prj_joborder_req` a INNER JOIN `prj_joborder_req_dtls` b ON (a.uniqval = b.uniqcode) WHERE a.vendor='$vendor_id' AND a.proj_id='$project_id' AND b.sub_proj_id='$Sbproject_id'  AND a.jon !='' AND a.app_status='1' AND a.block_req_raise !='1'  AND a.jo_acceptance='1'   GROUP BY a.jon");

    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = [
            'id' => $row['jon'],
            'jo_number' => 'JO-' . $row['jon']
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'SelectOptionFetch') {
    $headNm = $_POST['headNm'];
    $supquery = mysqli_query($con, "SELECT id, subtypenm, lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$headNm'");
    $lnkwith = $col_nm = '';

    if ($res = mysqli_fetch_object($supquery)) {
        $lnkwith = $res->lnkwith;
        $col_nm = $res->col_nm;
    } ?>
    <div class="form-group mb-1">
        <select name="prtclrNm" id="prtclrNm" class="form-control select2" onChange="load_data('', 0, '1')">
            <option value="">Select Particular</option>
            <?php
            if (!empty($lnkwith) && !empty($col_nm)) {
                $query = mysqli_query($con, "SELECT id, `$col_nm` AS col_value FROM `$lnkwith` WHERE id IS NOT NULL ORDER BY `$col_nm` ASC");
                while ($res = mysqli_fetch_object($query)) {
                    echo "<option value='{$res->id}'>{$res->col_value}</option>";
                }
            } else {
                echo "<option value=''> -NA- </option>";
            }
            ?>
        </select>
    </div>
<?php
} else if (isset($_POST['HeadId']) && $_POST['action'] == 'getsubHeadCategory') {

    $ityp      = $_REQUEST['HeadId'];
    $subHeadID = $_POST['subHeadID'] ?? '';

    $data = [];

    $res = mysqli_fetch_object(mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$ityp'"));

    $lnkwith = $res->lnkwith ?? '';
    $col_nm  = $res->col_nm ?? '';

    /* ================= GST SLAB ================= */
    if ($lnkwith === 'fin_gst_slab') {

        $query = mysqli_query($con, "SELECT id, `$col_nm` FROM `$lnkwith` WHERE status = '1'");

        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = [
                'id'        => $row['id'],
                'number' => $row[$col_nm]
            ];
        }
    } else if ($lnkwith === 'mstr_emp') {

        $empQuery = " SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.status = '1' UNION SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.status = '1' ORDER BY id ASC ";

        $sqs = mysqli_query($con, $empQuery);

        while ($rsm = mysqli_fetch_assoc($sqs)) {
            if ($rsm['name'] == '') continue;

            $data[] = [
                'id'        => $rsm['id'],
                'number' => $rsm['name'] . ' - ' . $rsm['position'] . ', (' . $rsm['employee_id'] . '), (' . $rsm['dept_name'] . ')'
            ];
        }
    } else {

        if ($col_nm != '') {

            $pan_col = $tan_col = $tin_col = '';

            $result = mysqli_query($con, "SHOW COLUMNS FROM `$lnkwith`");
            while ($col = mysqli_fetch_assoc($result)) {
                $field = strtolower($col['Field']);
                if (in_array($field, ['pan', 'supplier_pan', 'vendor_pan']) && !$pan_col) $pan_col = $col['Field'];
                if (in_array($field, ['tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan']) && !$tan_col) $tan_col = $col['Field'];
                if (in_array($field, ['gstin', 'sup_tin_no', 'tin_no']) && !$tin_col) $tin_col = $col['Field'];
            }

            $query = mysqli_query($con, "SELECT id, `$col_nm`, `$pan_col` AS pan, `$tan_col` AS tan, `$tin_col` AS tin, pan_or_tan_prefer FROM `$lnkwith` WHERE status = '1' AND group_subtype='$ityp' ");

            while ($row = mysqli_fetch_assoc($query)) {

                $pan = ($row['pan_or_tan_prefer'] == 0) ? $row['pan'] : $row['tan'];

                $data[] = [
                    'id'        => $row['id'],
                    'number' => $row[$col_nm] . ' (PAN: ' . $pan . ' / TIN: ' . $row['tin'] . ')'
                ];
            }
        } else {
            $data[] = [
                'id'        => 0,
                'number' => 'NA'
            ];
        }
    }
    
    $response = [
        'meta' => [
            'lnkwith' => $lnkwith,
            'col_nm'  => $col_nm
        ],
        'data' => $data
    ];
    
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
} else {
    echo 'Wrongly Called';
}
