<?php 
  if(!isset($_SESSION)) {
    session_start();
  }
?>

<?php
  // Start of Finance Module
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $adtn='';

  $commhdid = array("327","18","328"); // Commercial Dept Approval IDs
  $finempid = array("281","74"); // Financial Emp Approval IDs
  $finhdid = array("13","8","216");    // Financial Head Approval IDs

  if (in_array($sessionid, $commhdid)){
    $adtn=" AND x.`aprvl_status`= '0' ";
  }

  else if (in_array($sessionid, $finempid)) {
    $adtn=" AND x.`aprvl_status`= '1'";
  }

  else if (in_array($sessionid, $finhdid)) {
    $adtn=" AND x.`aprvl_status`= '2'";
  }

  // Cheque Processing

  $pndngassign_status='';
  $assignassign_status="";
  $recheckid="";
  $comhdid = array("327","18","328"); // Commercial Dept Approval IDs
  $finemplid = array("281","74","216"); // Financial Dept Approval IDs
  $finchdid = array("13","8"); // Financial Dept Approval IDs

  if (in_array($sessionid, $comhdid)) {
    $pndngassign_status="0";
    $assignassign_status="AND (x.assign_status='1' or x.assign_status='2')";
    $recheckid="4";
  }

  else if (in_array($sessionid, $finemplid)) {
    $pndngassign_status="1";
    $assignassign_status="AND x.assign_status='2'";
  }


  // LC Processing

  $myaprv=" AND d.`aprvr_stg`='' AND x.`aprv_status`= '' ";
  $adttn='';

  $myhold="AND d.`aprvr_stg`='' AND x.`aprv_status`= ''";
  $cmhdid = array("327","18","328","338");  // Commercial Dept Approval IDs  // 
  $fncempid = array("281","74","395");   // Financial Dept Approval IDs  //     
  $fnchdid = array("13","8","216","89");    // Financial Dept Approval IDs //


  if (in_array($_SESSION['ERP_SESS_ID'], $cmhdid)) {
    $adttn=" AND x.`aprv_status`= '0' ";
    $myaprv=" AND (d.`aprvr_stg`='1' or d.`aprvr_stg`='2' or d.`aprvr_stg`='3') AND ( x.`aprv_status`= '1' or x.`aprv_status`= '2' or x.`aprv_status`= '3' ) ";

    $mysessionid=$sessionid;
    $myhold="AND d.`aprvr_stg`='0' AND x.`aprv_status`= '0'";
  }

  else if (in_array($_SESSION['ERP_SESS_ID'], $fncempid)) {
    $adttn=" AND x.`aprv_status`= '1' ";
    $myaprv=" AND (d.`aprvr_stg`='2' or d.`aprvr_stg`='3') AND (x.`aprv_status`= '2' or x.`aprv_status`= '3' ) ";
    $mysessionid=$sessionid;
    $myhold="AND d.`aprvr_stg`='1' AND x.`aprv_status`= '1'";
  }

  else if (in_array($_SESSION['ERP_SESS_ID'], $fnchdid)) {

    $adttn=" AND x.`aprv_status`= '2' ";
    $myaprv=" AND d.`aprvr_stg`='3' AND x.`aprv_status`= '3' ";
    $mysessionid=$sessionid;
    $myhold="AND d.`aprvr_stg`='2' AND x.`aprv_status`= '2'";
  }

  // End of Finance Module


  // collection module .........

  $session_id = $_SESSION['ERP_SESS_ID'];
  $bill_approve='';
  $fistappid = array("13");             
  $secappid = array("18"); 
  $allappid = array("74");

  if(in_array($session_id, $fistappid)) {
    $bill_approve="first_approve_status = '0' AND second_approve_status = '0'";
  }

  else if (in_array($session_id, $secappid)) {
    $bill_approve="(first_approve_status = '1' AND second_approve_status = '0')";
  }

  else if (in_array($session_id, $allappid)) {
    $bill_approve="(first_approve_status = '0' AND second_approve_status = '0')  OR (first_approve_status = '1' AND second_approve_status='0')";
  }


  $bill_approve_ded='';
  $dedeappid = array("74");    

  if(in_array($session_id, $dedeappid)) {
    $bill_approve_ded="(x.approve_status='0')";
  }

  // End of collection...........

  // project module

  $jobapvf = array("82","288"); // Financial Emp Approval IDs
  $jobapvs = array("1","12");  
  $jobapp='';  // Financial Head Approval IDs

  if (in_array($sessionid, $jobapvf)) {
    $jobapp="first_stage_approve  = '0' AND second_stage_approve = '0'";
  }

  else if (in_array($sessionid, $jobapvs)) {
    $jobapp="first_stage_approve = '1' AND second_stage_approve = '0'";
  }


  $drawapvf = array("16"); // Financial Emp Approval IDs
  $drawapvs = array("1");  

  $drawapp='';  // Financial Head Approval IDs

  if (in_array($sessionid, $drawapvf)) {
    $drawapp="first_stg_apv  = '0'  AND secnd_stg_apv = '0'";
  }

  else if (in_array($sessionid, $drawapvs)) {
    $drawapp="first_stg_apv = '1' AND secnd_stg_apv = '0'";
  }
  //

  //HR module...........
  $supadm = array("1","42");
  //End of HR module...........
?>