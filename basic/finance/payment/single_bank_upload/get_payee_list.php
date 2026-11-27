<?php
include("../../../config.php");
include_once('../../../approvalmatrixfunction.php');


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

    echo "<option value=''>--- Pick A Payee Name ---</option>";

    if ($lnkwith === 'mstr_emp') {
        $qury = mysqli_query($con, "SELECT id, $col_nm FROM `$lnkwith` WHERE status='1' ORDER BY $col_nm ASC");
    } else{
       $qury = mysqli_query($con, "SELECT id, $col_nm FROM `$lnkwith` WHERE group_subtype='$othrhead'");

    }
    // $qury = mysqli_query($con, "SELECT id, $col_nm FROM `$lnkwith` WHERE group_subtype='$othrhead'");

    while ($row = mysqli_fetch_object($qury)) {
        $formatted = getpartynmFromotherhead($con, $othrhead, $row->id);
        $displayText = htmlspecialchars($formatted, ENT_QUOTES, 'UTF-8');
        echo "<option value='{$row->id}'>{$displayText}</option>";
    }
}
?>

<?php

function getpartynmFromotherhead($con, $othrhead, $particular) {

    // Step 1: Fetch the lnkwith and col_nm
    $subtype_query = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype 
        WHERE id = '$othrhead'
    ");
   
    $subtype = mysqli_fetch_object($subtype_query);

    if (!$subtype) {
        return 'Subtype not found';
    }

    $lnkwith = $subtype->lnkwith;
    $col_nm  = $subtype->col_nm;

    // Step 2: Special case: fin_gst_slab
    if ($lnkwith === 'fin_gst_slab') {
        $query = mysqli_query($con, "SELECT id, `$col_nm` 
            FROM `$lnkwith` 
            WHERE status = '1' AND id = '$particular'
        ");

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
        WHERE status = '1' AND id = '$particular' $where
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

<?php

// Fetch account number when a bank is selected
if (isset($_POST['getbankdetails'])) {
    $bankid = mysqli_real_escape_string($con, $_POST['getbankdetails']);
    $query = mysqli_query($con, "SELECT `accntnum` FROM `fin_bankaccount` WHERE `id`='$bankid' AND `status`='1'");
    if ($row = mysqli_fetch_assoc($query)) {
        echo json_encode(['accntnum' => $row['accntnum']]);
    } else {
        echo json_encode(['accntnum' => '']);
    }
    exit;
}



//  Fetch Sub Projects based on Project
if (isset($_POST['project_id'])) {

    // echo "Received orgpdfrm = " . $_POST['project_id'];
    //  exit();

    $project_id = mysqli_real_escape_string($con, $_POST['project_id']);
    $subqry = mysqli_query($con, "SELECT * FROM prj_subproject WHERE pid='$project_id' AND status='1'");

    if (mysqli_num_rows($subqry) > 0) {
        $subprj = "<option value=''>--- Pick Sub Project ---</option>";
        while ($row = mysqli_fetch_object($subqry)) {
            $subprj .= "<option value='".$row->id."'>".$row->spname."</option>";
        }
    } else {
        $subprj = "<option value=''>No Sub Project Found</option>";
    }

    echo json_encode(['subprj' => $subprj]);
    exit;
}


if (isset($_POST['organisation'])) {
    $organisation = mysqli_real_escape_string($con, $_POST['organisation']);

    // 1. Fetch projects
    $orgqr = mysqli_query($con, "SELECT * FROM `prj_project` WHERE status='1' AND (ptype_org='$organisation' OR ptype='Corporate')");
    if (mysqli_num_rows($orgqr) > 0) {
        $prj = "<option value=''>--- Pick Project ---</option>";
        while ($getprj = mysqli_fetch_object($orgqr)) {
            $prj .= "<option value='".$getprj->id."'>".$getprj->pname."</option>";
        }
    } else {
        $prj = "<option value=''>No Project Found</option>";
    }

    // 2. Fetch bank accounts
    $gtbacc = mysqli_query($con, "SELECT `accnm`,`id` FROM `fin_bankaccount` WHERE `orgid`='$organisation' AND `status`='1'");
    $bacc = "<option value=''>Pick A Bank Account</option>";
    while ($fthbacc = mysqli_fetch_object($gtbacc)) {
        $bacc .= "<option value='".$fthbacc->id."'>".$fthbacc->accnm."</option>";
    }

    echo json_encode(['tprj' => $prj, 'accounts' => $bacc]);
    exit;
}

function getHeadDropdown($con, $selected_head_id = '') {
      $options = "<option value=''>-- Select Head --</option>";

      $query = "SELECT id, subtypenm FROM fin_grouping_subtype WHERE status = '1' 
                  AND lnkwith != 'Indivisual' AND lnkwith != '' ORDER BY subtypenm ASC";

      $result = mysqli_query($con, $query);

      while ($row = mysqli_fetch_object($result)) {
          $selected = ($row->id == $selected_head_id) ? 'selected' : '';
          $options .= "<option value='{$row->id}' {$selected}>{$row->subtypenm}</option>";
      }
      return $options;
  }

?>


