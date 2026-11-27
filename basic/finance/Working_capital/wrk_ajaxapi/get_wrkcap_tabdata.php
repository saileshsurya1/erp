<?php
  // Including necessary files and authentication
  require_once('../../../auth.php');
  require_once('../../../authadmin.php'); // Only for Admins
  require_once('../../../config.php'); // Configuration for DB
  
  // Setting the response as an array to handle data in JSON format
  $response = array("tbl" => "");

  // Get current date
  $today_date = date("Y-m-d");
  $session_id = $_SESSION['ERP_SESS_ID'];
  
  // Employee IDs for different users
  $empId = array('43'); // Sangram
  $empId1 = array('584'); // Prabodh

  // Validate POST data
  $tab_type = isset($_POST['tab_type']) ? $_POST['tab_type'] : 'all';

  // Determine which query to execute based on tab_type
  switch ($tab_type) {
    case 'pending':
      if (in_array($session_id, $empId)) {
        $query = "SELECT * FROM `fin_work_capital` WHERE `firstg_apv`='0' AND `scndstg_apv`='0' AND `status`='1' ORDER BY `id` DESC";
      } elseif (in_array($session_id, $empId1)) {
        $query = "SELECT * FROM `fin_work_capital` WHERE `firstg_apv`='1' AND `scndstg_apv`='0' AND `status`='1' ORDER BY `id` DESC";
      }
      break;
    case 'recheck':
      $query = "SELECT * FROM `fin_work_capital` WHERE `created_by`='$session_id' AND ((`firstg_apv`='2' AND `scndstg_apv`='0') OR (`firstg_apv`='1' AND `scndstg_apv`='2')) AND `status`='1' ORDER BY `id` DESC";
      break;
    case 'live':
      $query = "SELECT * FROM `fin_work_capital` WHERE `firstg_apv`='1' AND `scndstg_apv`='1' AND `status`='1' ORDER BY `id` DESC";
      break;
    case 'closed':
      $query = "SELECT * FROM `fin_work_capital` WHERE (`firstg_apv`='3' AND `scndstg_apv`='0') OR (`firstg_apv`='1' AND `scndstg_apv`='3') AND `status`='1' ORDER BY `id` DESC";
      break;
    default:
      $query = "SELECT * FROM `fin_work_capital` WHERE `status`='1' ORDER BY `id` DESC";
  }

  // Execute the query
  $result = mysqli_query($con, $query);
  
  if (!$result) {
    $response['tbl'] = '<p>Error executing query.</p>';
    echo json_encode($response);
    exit();
  }

  // Generate the table output
  $output = '<table class="table table-striped table-bordered table-hover w-100">';
  $output .= '<thead style="background-color: antiquewhite; position: sticky; top: 0; z-index: 1;">';
  $output .= '<tr><th>SL.NO.</th><th>ORGANISATION</th><th>LOAN TYPE</th><th>INST TYPE</th><th>INST NAME</th><th>SANCTION ID</th><th>LOAN AC NO</th><th>LOAN SUB TYPE</th><th>PRIMARY LIMIT</th><th>UTILIZED LIMIT</th><th>AVAILABLE LIMIT</th><th>RATE OF INT</th><th>CREATED BY</th><th>STATUS</th><th>DETAILS</th></tr>';
  $output .= '</thead><tbody>';

  // Process each result row
  $i = 0;
  while ($fetch = mysqli_fetch_object($result)) {
    $i++;

    // Fetch additional details as per your previous logic
    $organisationQuery = "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'";
    $organisationResult = mysqli_query($con, $organisationQuery);
    $organisation = mysqli_fetch_object($organisationResult);

    // Sanction details
    $sancQuery = "SELECT * FROM `fin_loan_sanction` WHERE `sanc_id`='$fetch->sanction_name' AND id IN((SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id))";
    $sancResult = mysqli_query($con, $sancQuery);
    $sanc = mysqli_fetch_object($sancResult);

    // Display row
    $output .= "<tr>";
    $output .= "<td>$i</td>";
    $output .= "<td>$organisation->organisation</td>";
    // ... More fields go here following similar structure
    $output .= '<th>' . $fetch->loantype . '</th>';
    $output .= '<th>' . $fetch->intitnfrom_typ . '</th>';
    $output .= '<th>' . $fetch->bnkname . '</th>';
    $output .= '<th>' . $ftch_sanc->sanc_id . '</th>';
    $output .= '<th>' . $fetch->bnkaccno . '</th>';
    $output .= '<th>' . $fetch->loansub_typ . '</th>';
    $output .= '<th>' . $res_primary_limit->loan_limit . '</th>';
    $output .= '<th>' . $utilized_limit . '</th>';
    $output .= '<th>' . number_format($available, 2) . '</th>';
    $output .= '<th>' . $fetch->rtofintrst . '</th>';
    $output .= '<th>' . $ftch_crtby->fullname . '</th>';
    $output .= '<th><span style=' . $color . '><b>' . $status . '</b></span></th>';
    $output .= '<th><a href="view_wrkcaptl_loan.php?id=' . $fetch->id . '" style="text-decoration:none;' . $disable_ev . '" class="btn btn-primary btn-xs"><b>View</b></a> <br> <b style="color:maroon;">' . $check_expired . '</b>' . $edit_html . '</th>';
    $output .= "</tr>";
  }

  $output .= '</tbody></table>';
  
  // Set the response
  $response["tbl"] = $output;
  
  // Send JSON response
  echo json_encode($response);
?>
