<?php require_once('../../config.php');
// Page Created by Swagatika Parida
// Used only for the Direct Ledger form and Edit page. 

if ($_POST['type'] == 'orgnm') {
    if (isset($_POST['orgid'])) {
        $orgid = $_POST['orgid'];
        $sql = mysqli_query($con, "SELECT `id`, `pname` FROM `prj_project` WHERE (`ptype_org`='$orgid' OR `ptype` = 'Corporate') AND status='1'");
        $res = mysqli_fetch_object($sql);
        if (mysqli_num_rows($sql) > 0) {
            echo "<option value=''>Select Project</option>";
            while ($row = mysqli_fetch_object($sql)) {
                echo "<option value='" . $row->id . "'>" . $row->pname . "</option>";
            }
        } else {
            echo "<option value='0'>NA</option>";
        }
    }
} else if ($_POST['type'] == 'head') {
    if (isset($_POST['othrhead'])) {
        $othrhead = $_POST['othrhead'];
        $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$othrhead'");
        $res = mysqli_fetch_object($sql);
        $lnkwith = $res->lnkwith;
        $col_nm = $res->col_nm;
        $options = "<option value=''>Select A Particular Name</option>";
        if ($col_nm != '') {
            if ($othrhead == 1 || $othrhead == 2 || $othrhead == 3 || $othrhead == 10 || $othrhead == 38 || $othrhead == 65 || $othrhead == 66 || $othrhead == 67 || $othrhead == 78) {
                $where = "";
            } else {
                $where = " WHERE group_subtype=$othrhead";
            }
            $qury = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith" . $where);
            while ($row = mysqli_fetch_object($qury)) {
                $options .= "<option value='" . $row->id . "'>" . $row->$col_nm . "</option>";
            }
        } else {
            $options = "<option value='0'>NA</option>";
        }
        echo json_encode([
            'options' => $options,
            'linkedwith' => $lnkwith
        ]);
    }
} else if ($_POST['type'] == 'prjid') {
    if (isset($_POST['prjid'])) {
        $prjid = $_POST['prjid'];
        $spqr = mysqli_query($con, "SELECT id,spname FROM `prj_subproject` WHERE `pid`='$prjid' AND status='1'");
        if (mysqli_num_rows($spqr) > 0) {
            echo "<option value=''>Select Sub Project</option>";
            while ($sprjnm = mysqli_fetch_object($spqr)) {
                echo "<option value='" . $sprjnm->id . "'>" . $sprjnm->spname . "</option>";
            }
        } else {
            echo "<option value=''>NA</option>";
        }
    }
}

function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}
function getpartynmFromotherhead($con, $othrhead, $particular)
{
    // Step 1: Fetch the lnkwith and col_nm
    $subtype_query = mysqli_query($con, " SELECT lnkwith, col_nm  FROM fin_grouping_subtype  WHERE id = '$othrhead' ");

    $subtype = mysqli_fetch_object($subtype_query);

    if (!$subtype) {
        return 'Subtype not found';
    }

    $lnkwith = $subtype->lnkwith;
    $col_nm = $subtype->col_nm;

    // Step 2: Special case: fin_gst_slab
    if ($lnkwith === 'fin_gst_slab') {
        $query = mysqli_query($con, " SELECT id, `$col_nm`  FROM `$lnkwith`  WHERE status = '1' AND id = '$particular' ");

        if ($row = mysqli_fetch_assoc($query)) {
            return htmlspecialchars($row[$col_nm]);
        } else {
            return 'No record found in fin_gst_slab';
        }
    }

    // Step 3: Special case: mstr_emp
    if ($lnkwith === 'mstr_emp') {
        return getemployeedetails($con, $particular); // Assuming it returns a string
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

    if (!$pan_col || !$tan_col) {
        return 'PAN/TAN columns not found in the linked table';
    }

    // Optional filtering by group_subtype
    $where = "";
    $ids_query = mysqli_query($con, "SELECT id FROM fin_grouping_subtype WHERE col_nm LIKE '%$col_nm%'");
    $ids = [];
    while ($id_row = mysqli_fetch_assoc($ids_query)) {
        $ids[] = $id_row['id'];
    }
    if (!empty($ids) && in_array($othrhead, $ids)) {
        $where = "AND group_subtype = '$othrhead'";
    }

    // Step 5: Final query to fetch party data
    $query = mysqli_query($con, " SELECT id, `$col_nm` AS name, `$pan_col` AS pan, `$tan_col` AS tan, `$tin_col` AS tin, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt  FROM `$lnkwith` WHERE status = '1' AND id = '$particular' $where ");

    if ($row = mysqli_fetch_assoc($query)) {
        $state = '';
        $state_id = mysqli_real_escape_string($con, $row['supplyplace']);
        $state_query = mysqli_query($con, "SELECT sname FROM prj_state WHERE id = '$state_id'");
        if ($state_row = mysqli_fetch_object($state_query)) {
            $state = $state_row->sname;
        }
        return $row['name'] . " (" . $row['pan'] . ", " . $row['tin'] . ", " . $state . ", " . $row['bilphone'] . ", " . $row['dprtmnt'] . ")";
    } else {
        return 'Party not found';
    }
}
?>