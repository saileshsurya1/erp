<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('../../auth.php');
require_once('../../config.php');

if (isset($_POST['dd_id'])) {
    try {
        $dd_id = mysqli_real_escape_string($con, $_POST['dd_id']);
        
        error_log("Fetching DD details for ID: " . $dd_id); 
        
        // Fetch all required fields directly from fin_payment_request_dd
        $query = "SELECT dd.amount, dd.beneficiary_name, dd.payable_branch, dd.dd_accntno, dd.dd_banknm, dd.dd_bnkifsc, dd.dd_ciforcrno, dd.dd_head 
                  FROM fin_payment_request_dd dd
                  WHERE dd.id = '$dd_id'";
        
        error_log("Query: " . $query);
        
        $result = mysqli_query($con, $query);
        
        if (!$result) {
            error_log("Query error: " . mysqli_error($con));
            echo json_encode(['success' => false, 'message' => 'Query error: ' . mysqli_error($con)]);
            exit;
        }
        
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            
            // Resolve beneficiary name using dd_head
            $benfry_name = $row['beneficiary_name'];
            if ($row['dd_head']) {
                // Get lnkwith and col_nm from fin_grouping_subtype
                $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='{$row['dd_head']}'");
                if ($sql && mysqli_num_rows($sql) > 0) {
                    $res = mysqli_fetch_object($sql);
                    $lnkwith = $res->lnkwith;
                    $col_nm = $res->col_nm;
                    
                    // Query the actual table to get the beneficiary name
                    if ($lnkwith && $col_nm) {
                        $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='{$row['beneficiary_name']}'");
                        if ($gtprtclr && mysqli_num_rows($gtprtclr) > 0) {
                            $fthprtclr = mysqli_fetch_object($gtprtclr);
                            $benfry_name = $fthprtclr->$col_nm;
                        }
                    }
                }
            }
            
            // Get head id (dd_head) for Purpose dropdown
            $purpose = $row['dd_head'];
            
            echo json_encode([
                'success' => true,
                'dd_amt' => $row['amount'],
                'benfry_dd' => $benfry_name,
                'pbranch_dd' => $row['payable_branch'],
                'dd_accntno' => $row['dd_accntno'],
                'dd_banknm' => $row['dd_banknm'],
                'dd_bnkifsc' => $row['dd_bnkifsc'],
                'dd_ciforcrno' => $row['dd_ciforcrno'],
                'purpose_dd' => $purpose
            ]);
        } else {
            error_log("No rows found for ID: " . $dd_id);
            echo json_encode(['success' => false, 'message' => 'DD details not found']);
        }
    } catch (Exception $e) {
        error_log("Exception: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'dd_id not provided']);
}
?>
