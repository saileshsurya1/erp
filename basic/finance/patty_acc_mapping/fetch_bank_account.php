<?php
require_once('../../auth.php'); 
require_once('../../config.php'); 


// --- FEATURE 1: SUB-PROJECT FETCHING
// if (isset($_POST['project_id'])) {
//     $project_id = (int)$_POST['project_id']; 

//     $query = "SELECT id, spname FROM prj_subproject WHERE pid = '$project_id' ORDER BY spname ASC";
//     $result = mysqli_query($con, $query);

//     echo '<option value="">--Select Sub Project--</option>';

//     if (mysqli_num_rows($result) > 0) {
//         while ($row = mysqli_fetch_assoc($result)) {
//             echo '<option value="' . (int)$row['id'] . '">' . htmlspecialchars($row['spname']) . '</option>';
//         }
//     } else {
//         echo '<option value="" disabled>No Sub Projects Available</option>';
//     }
//     exit; 
// }

if (!empty($_POST['acc_id'])) {

    $acc_id = mysqli_real_escape_string($con, $_POST['acc_id']);

    $q = mysqli_query($con,"SELECT accntnum, acc_type, bnkname, orgid FROM fin_bankaccount WHERE id='$acc_id' LIMIT 1");

    $rowAcc = mysqli_fetch_assoc($q);
    if (!$rowAcc) {
        echo json_encode(['status' => 'error', 'message' => 'Account record not found']);
        exit;
    }

    $accntnum = $rowAcc['accntnum'];
    $acc_type = $rowAcc['acc_type'];
    $bnkid    = $rowAcc['bnkname'];

    // 2. Duplicate check
    $chk = mysqli_query($con, "SELECT id FROM fin_patty_cash WHERE acc_number='$accntnum' AND (patty_appr_status != 6 OR edit_version > 0) LIMIT 1");
    if (mysqli_num_rows($chk) > 0) {
        echo json_encode(['status' => 'exists']);
        exit;
    }

    // 3. Logic to get Bank/Branch names based on type
    $bankname = 'Not Available';
    $branch_name = 'Not Available';
    $acctype_label = 'Unknown';

    if ($acc_type == '1') {
        $queryfetch1 = mysqli_query($con, "SELECT bnkname, branch FROM fin_bank WHERE id='$bnkid'");
        if ($res_1 = mysqli_fetch_object($queryfetch1)) {
            $bankname = $res_1->bnkname ?: 'Not Available';
            $branch_name = $res_1->branch ?: 'Not Available';
        }
        $acctype_label = 'Bank';
    } elseif ($acc_type == '2') {
        $queryfetch1 = mysqli_query($con, "SELECT alies_name, bnkloc FROM fin_work_capital WHERE id='$bnkid'");
        if ($res_1 = mysqli_fetch_object($queryfetch1)) {
            $bankname = $res_1->alies_name ?: 'Not Available';
            $branch_name = $res_1->bnkloc ?: 'Not Available';
        }
        $acctype_label = 'Working Capital';
    }

    // 4. Final Fetch joined with Organization table
    // Aliasing 'orgid' to 'org_id' and 'organisation' to 'org_name' for cleaner JS access
    $sql = "SELECT fa.accnm, fa.accntnum, fa.orgid AS org_id, po.organisation  
            FROM fin_bankaccount fa
            LEFT JOIN prj_organisation po ON fa.orgid = po.id 
            WHERE fa.id = '$acc_id' LIMIT 1";

    $res = mysqli_query($con, $sql);

    if ($row = mysqli_fetch_assoc($res)) {
        // Merge dynamic bank info and labels into the data array
        $row['bnkname'] = $bankname;
        $row['branch'] = $branch_name;
        $row['acc_type_label'] = $acctype_label;
        $row['acc_type'] = $acc_type; // This is the ID (1 or 2)

        echo json_encode([
            'status' => 'success',
            'data' => $row
        ]);
    } else {
        echo json_encode(['status' => 'error']);
    }
}

if(isset($_POST['operator_name'])) {
    $opertor_id = mysqli_real_escape_string($con, $_POST['operator_name']);

    $query = "SELECT x.prj_id, x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON (x.ref_id = 0 AND x.emp_name = y.id) OR (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id) WHERE x.emp_name = '$opertor_id' AND y.status = '1'";
                    
    $res = mysqli_query($con, $query);
    $data = mysqli_fetch_assoc($res);
    
    echo json_encode($data);
    exit;
}


?>