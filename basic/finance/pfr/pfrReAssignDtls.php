<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
require_once('../../workflownotif.php');

//======================================================================================
// Module Name: Finance Module
// Page Name: pfrReAssignDtls. By Sreedhar Panigrahi
// About Page: This page is used for Update the PFR reponsible persion Edit or Update.
// Creation By: Sreedhar Panigrahi
// Creation Date: 04-11-2024
// Modification By: Sreedhar Panigrahi
// Modification Date: 04-11-2024 
// Database Tables: pfr, pfr_details, pfr_history, fin_payment_request_other
//======================================================================================
if (session_id() == "") {
      session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$createdDateTime = date('Y-m-d H:i:s');

$user_ip = $_SERVER['REMOTE_ADDR'];

$OtherId = isset($_POST['otherid']) ? $_POST['otherid'] : null;
$PFRid = isset($_POST['pfr_id']) ? $_POST['pfr_id'] : null;
$resPerson = isset($_POST['resPerson']) ? $_POST['resPerson'] : null;
$descpp = mysqli_real_escape_string($con, isset($_POST['descpp']) ? $_POST['descpp'] : '');
$pfrTargetTime = date('Y-m-d', strtotime(isset($_POST['pfrTargetTime']) ? $_POST['pfrTargetTime'] : ''));

// Check if required fields are filled
if (empty($OtherId) || empty($PFRid) || empty($resPerson) || empty($pfrTargetTime) || empty($descpp)) {
      echo json_encode(['status' => 'error', 'message' => 'Required fields are missing. Please try again or contact support.']);
      exit;
}

if ($OtherId != 0 && $PFRid != 0) {
      // Start transaction
      mysqli_begin_transaction($con);

      try {
            // Fetch responsible person ID
            $fetch = mysqli_query($con, "SELECT x.id AS OtherId, x.payreq_by_id, y.res_person,y.oreqnum, m.fullname  FROM fin_payment_request_others AS y  LEFT JOIN fin_all_pay_request AS x ON x.pay_request_id = y.payreq_id  LEFT JOIN mstr_emp AS m ON m.id = y.res_person  WHERE y.id = '$OtherId'");

            if ($fetch && mysqli_num_rows($fetch) > 0) {
                  $result = mysqli_fetch_object($fetch);
                  $Old_resPersonId = $result->res_person;
                  $Old_resPersonNm = $result->fullname;
                  $payreq_by_id = $result->payreq_by_id;
                  $oreqnum = $result->oreqnum;

                //   if ($sessionid == $payreq_by_id) {  //#This condition is commented as per the Great managment team 07-11-2024 (they want all can reassign who have the acess)
                        // Update both tables in a transaction
                        $updatequery = mysqli_query($con, "UPDATE fin_payment_request_others SET res_person = '$resPerson', pfr_comp_time = '$pfrTargetTime' WHERE id = '$OtherId'");
                        $updatequery2 = mysqli_query($con, "UPDATE pfr  SET res_person = '$resPerson'  WHERE id = '$PFRid'");

                        // Fetch new responsible person's name
                        $fetchCurentName = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$resPerson'");

                        if ($fetchCurentName && mysqli_num_rows($fetchCurentName) > 0) {
                              $result3 = mysqli_fetch_object($fetchCurentName);
                              $Present_resPersonNm = $result3->fullname;
                              $remark = "$Old_resPersonNm Changed to $Present_resPersonNm";

                              $historyinsert = mysqli_query($con, "INSERT INTO pfr_history (pfr_id, fin_oth_req_id, message, created_at, created_by, remarks, stage_no, act_status, IP_Adds) VALUES ('$PFRid', '$OtherId', '$descpp', '$createdDateTime', '$sessionid', '$remark', NULL, 319, '$user_ip')");
                        } else {
                              throw new Exception("Failed to fetch responsible person's name.");
                        }

                        if ($updatequery && $updatequery2 && $historyinsert) {

                              $notificationmsg = "You have been assigned as the Responsible Person for updating the PFR details for Payment Request Number - " . $oreqnum . ".   " . $_SESSION['ERP_SESS_FULLNAME'] . " is assigned you as a PFR Responsible Person  ";
                            //   saveNotice($con, $OtherId, 'PFR', '', "finance/pfr/update_pfr_details.php?id=$OtherId", '', $notificationmsg, $resPerson,  $sessionid, $createdDateTime);
                              sendWfnotification($con, $notificationmsg, $OtherId, 'PFR', $oreqnum, '', $resPerson, "finance/pfr/update_pfr_details.php?id=$OtherId", $sessionid);

                              mysqli_commit($con); // Commit the transaction
                              echo json_encode(['status' => 'success', 'message' => 'PFR Responsible Person Changes saved successfully!']);
                        } else {
                              throw new Exception("Failed to update records.");
                        }
                //   } else {
                //         echo json_encode(['status' => 'error', 'message' => 'Unauthorized action.']);
                //   }
            } else {
                  echo json_encode(['status' => 'error', 'message' => 'Record not found.']);
            }
      } catch (Exception $e) {
            mysqli_rollback($con); // Rollback transaction if any query fails
            echo json_encode(['status' => 'error', 'message' => 'Error processing request: ' . $e->getMessage()]);
      }
} else {
      echo json_encode(['status' => 'error', 'message' => 'Invalid request. Please check your input.']);
}
