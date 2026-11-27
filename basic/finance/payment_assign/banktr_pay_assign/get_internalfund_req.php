<?php 
require_once('../../../auth.php');
require_once('../../../config.php');

if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to   = $_GET['trans_to']; 
    $orga_id    = mysqli_real_escape_string($con, $_GET['organisation_id']);
    $trnsc_type = strtoupper(trim($_GET['trnsc_type']));

    
    if (!in_array($trnsc_type, ['DEBIT', 'CREDIT'])) {
        echo json_encode([]);
        exit;
    }
    $detail_type = ($trnsc_type == 'DEBIT') ? 'FROM' : 'TO';

    $trnsc_type_sql = mysqli_real_escape_string($con, $trnsc_type);
    $detail_type_sql = mysqli_real_escape_string($con, $detail_type);


    
    // echo"SELECT x.id, x.request_num AS pr_num
    //           FROM internal_fund_transfer x
    //           INNER JOIN internal_fund_transfer_details d
    //               ON x.id = d.parent_id
    //           WHERE d.org_id = '$orga_id'
    //             AND UPPER(TRIM(d.type)) = '$detail_type_sql'
    //             AND x.approval_status = '1' AND x.banking_status = '1' AND x.payment_status = '0'
    //             AND NOT EXISTS (SELECT 1
    //                 FROM fin_payment_entry fpe
    //                 WHERE fpe.preqnum = x.request_num
    //                   AND UPPER(TRIM(fpe.trnsc_type)) = '$trnsc_type_sql')";exit;
    
    $query = "SELECT x.id, x.request_num AS pr_num
              FROM internal_fund_transfer x
              INNER JOIN internal_fund_transfer_details d
                  ON x.id = d.parent_id
              WHERE d.org_id = '$orga_id'
                AND UPPER(TRIM(d.type)) = '$detail_type_sql'
                AND x.approval_status = '1' AND x.banking_status = '1' AND x.payment_status = '0'
                AND NOT EXISTS (SELECT 1
                    FROM fin_payment_entry fpe
                    WHERE fpe.preqnum = x.request_num
                      AND UPPER(TRIM(fpe.trnsc_type)) = '$trnsc_type_sql')";
    $result = mysqli_query($con, $query);
    $response = [];

    if ($result) {
        while ($row = mysqli_fetch_object($result)) {  
            $response[] = $row;
        }
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>