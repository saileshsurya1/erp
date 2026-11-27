<?php
require_once('../../config.php');
// === Helper Function to fetch PAN ===
function getPan($lnkwith, $id, $con)
{
  $pan = '';
  switch ($lnkwith) {
    case 'prj_supplier':
      $row = mysqli_fetch_object(mysqli_query($con, "SELECT supplier_pan AS pan FROM prj_supplier WHERE id = '$id'"));
      $pan = !empty($row->pan) ? $row->pan : '';
      break;
    case 'prj_vendor':
      $row = mysqli_fetch_object(mysqli_query($con, "SELECT vendor_pan AS pan FROM prj_vendor WHERE id = '$id'"));
      $pan = !empty($row->pan) ? $row->pan : '';
      break;
    case 'prj_transport':
      $row = mysqli_fetch_object(mysqli_query($con, "SELECT pan FROM prj_transport WHERE id = '$id'"));
      $pan = !empty($row->pan) ? $row->pan : '';
      break;
    case 'prj_creditor':
      $row = mysqli_fetch_object(mysqli_query($con, "SELECT pan FROM prj_creditor WHERE id = '$id'"));
      $pan = !empty($row->pan) ? $row->pan : '';
      break;
    case 'fin_customers':
      $row = mysqli_fetch_object(mysqli_query($con, "SELECT pan FROM fin_customers WHERE id = '$id'"));
      $pan = !empty($row->pan) ? $row->pan : '';
      break;
  }
  return $pan;
}
if ($_POST['action'] == "check_accuntno") {
  $account_no     = trim($_POST['account_numbr']);
  $rowid          = !empty($_POST['rowid']) ? trim($_POST['rowid']) : '';
  $subtype        = !empty($_POST['subtype']) ? trim($_POST['subtype']) : '';
  $beneficiary_nm = !empty($_POST['beneficiary_nm']) ? trim($_POST['beneficiary_nm']) : '';

  // Get subtype details of new request
  $detailsQry = mysqli_query($con, "SELECT * FROM fin_grouping_subtype WHERE id = '{$subtype}'");
  $fthdDeQry  = mysqli_fetch_object($detailsQry);
  // === Step 1: Block same subtype + same beneficiary + same account
  $dupQry = "SELECT * FROM fin_beneficiary_accuntdtls WHERE account_no='$account_no' AND subtype='$subtype' AND beneficiary_nm='$beneficiary_nm' AND apvl_status !='6'";
  if (!empty($rowid)) {
    $dupQry .= " AND id != '$rowid'";
  }
  $dupCheck = mysqli_query($con, $dupQry);
  if (mysqli_num_rows($dupCheck) > 0) {
    echo "4"; // same subtype + beneficiary + account already exists
    exit;
  }
  // === Step 2: Employee check only account number
  if ($fthdDeQry->lnkwith == 'mstr_emp') {
    $q = "SELECT * FROM fin_beneficiary_accuntdtls 
          WHERE account_no='$account_no' AND apvl_status != '6'";
    if (!empty($rowid)) {
        $q .= " AND id != '$rowid'";
    }
    $exists = mysqli_query($con, $q);

    $allowReuse = true; // assume allowed by default

    while ($existRow = mysqli_fetch_object($exists)) {
        // Check if beneficiary is an employee and their status
        $empRow = mysqli_fetch_object(mysqli_query($con, "SELECT status FROM mstr_emp WHERE id='{$existRow->beneficiary_nm}'"));
        if ($empRow && $empRow->status == 1) {
            // Active employee already has this account block
            $allowReuse = false;
            break;
        }
        // If status = 0 (resigned), continue allowing
    }

    echo $allowReuse ? "0" : "1"; // 0 = allowed, 1 = not allowed
    exit;
  }
  // === Step 3: Fetch PAN of new entry
  $new_pan = getPan($fthdDeQry->lnkwith, $beneficiary_nm, $con);
  // === Step 4: Check existing accounts
  $q = "SELECT * FROM fin_beneficiary_accuntdtls WHERE account_no='$account_no' AND apvl_status !='6'";
  if (!empty($rowid)) {
    $q .= " AND id != '$rowid'";
  }
  $existingAcc = mysqli_query($con, $q);
  if (mysqli_num_rows($existingAcc) > 0) {
    $existRow     = mysqli_fetch_object($existingAcc);
    $existSubtype = $existRow->subtype;
    $existBenefNm = $existRow->beneficiary_nm;
    // Get old PAN
    $subtypeQry = mysqli_query($con, "SELECT * FROM fin_grouping_subtype WHERE id = '{$existSubtype}'");
    $subObj     = mysqli_fetch_object($subtypeQry);
    $old_pan    = getPan($subObj->lnkwith, $existBenefNm, $con);

    // === Step 5: Compare PANs
    if(empty($old_pan) || empty($new_pan)) {
      echo "3"; // PAN missing - not allowed
    } elseif ($old_pan !== $new_pan) {
      echo "2"; // exists but with different PAN
    } else {
      echo "0"; // exists and PAN matches
    }
  } else {
    echo "0"; // available
  }
}
?>
