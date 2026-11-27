<?php
require_once('../../config.php');

$action = $_REQUEST['action'];
if ($action == "check_accuntno") {
  $account_numbr = $_POST['account_numbr'];
  $query = "SELECT CASE 
                WHEN (SELECT COUNT(*) FROM fin_beneficiary_accuntdtls WHERE TRIM(account_no) = '$account_numbr' AND apvl_status !='6') > 0 
                    THEN 'Beneficiary Exists' 
                WHEN (SELECT COUNT(*) FROM creditor_bank_details WHERE TRIM(account_no) = '$account_numbr') > 0 
                    THEN 'Creditor Exists' 
                ELSE 'Not Found' 
              END AS result";

  $sql = mysqli_query($con, $query);
  $row = mysqli_fetch_assoc($sql);
  if ($row['result'] == 'Not Found') {
    echo "0";
  } else {
    echo "1";
  }
}
if ($action == "check_accuntno_onEdit") {
  $account_numbr = trim($_POST['account_numbr']);
  $id = $_POST['id'];

  $query = "SELECT CASE 
                WHEN (SELECT COUNT(*) FROM fin_beneficiary_accuntdtls 
                      WHERE TRIM(account_no) = '$account_numbr' 
                        AND apvl_status !='6') > 0 
                    THEN 'Beneficiary Exists' 
                WHEN (SELECT COUNT(*) FROM creditor_bank_details 
                      WHERE TRIM(account_no) = '$account_numbr' 
                        AND parent_id != '$id') > 0 
                    THEN 'Creditor Exists' 
                ELSE 'Not Found' 
              END AS result";

  $sql = mysqli_query($con, $query);
  $row = mysqli_fetch_assoc($sql);
  if ($row['result'] == 'Not Found') {
    echo "0";
  } else {
    echo "1";
  }
}
