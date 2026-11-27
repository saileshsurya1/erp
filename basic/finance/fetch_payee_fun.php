<?php
function getpartynmFromotherhead($con, $othrhead, $particular) {

    // Step 1: Fetch thelnkwith and col_nm
    $subtype_query = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype 
        WHERE id = '$othrhead'");
   
    $subtype = mysqli_fetch_object($subtype_query);

    if (!$subtype) {
        return 'Subtype not found';
    }

    $lnkwith = $subtype->lnkwith;
    $col_nm  = $subtype->col_nm;  

    // Step 2: Special case: fin_gst_slab
    if ($lnkwith === 'fin_gst_slab') {
        $query = mysqli_query($con, "SELECT id, `$col_nm` FROM `$lnkwith` 
            WHERE id = '$particular'");

        if ($row = mysqli_fetch_assoc($query)) {
            return htmlspecialchars($row[$col_nm]);
        } else {
            return 'No record found in fin_gst_slab';
        }
    }

    // Step 3: Special case: mstr_emp
    if ($lnkwith === 'mstr_emp') {
        return getAllemployeedetails($con, $particular,1); // Assuming it returns a string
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
    $ids_query = mysqli_query($con, "SELECT id 
        FROM fin_grouping_subtype 
        WHERE col_nm LIKE '%$col_nm%'
    ");
    $ids = [];
    while ($id_row = mysqli_fetch_assoc($ids_query)) {
        $ids[] = $id_row['id'];
    }
    if (!empty($ids) && in_array($othrhead, $ids)) {
        $where = "AND group_subtype = '$othrhead'";
    }

    // Step 5: Final query to fetch party data
    $query = mysqli_query($con, "SELECT id, `$col_nm` AS name, 
               `$pan_col` AS pan, `$tan_col` AS tan, `$tin_col` AS tin,
               pan_or_tan_prefer, supplyplace, bilphone, dprtmnt 
        FROM `$lnkwith` 
        WHERE  id = '$particular' $where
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
        return 'Party not found';
    }
}

?>