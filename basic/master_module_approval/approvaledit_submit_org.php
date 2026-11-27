<?php
require_once('../config.php');
require_once('../auth.php');
error_reporting(0);
?>
<?php
if (isset($_POST['aprid'])) {
  $parent_id = $_POST['aprid'];
  // $financial_status = $_POST['fin_sts'];
  $organisation = isset($_POST['organisation']) ? $_POST['organisation'] : "";
  $audit_req = isset($_POST['adr']) ? $_POST['adr'] : "";
  $priority_req = isset($_POST['priority_req']) ? $_POST['priority_req'] : "0";
  $final_stage_req = isset($_POST['stg']) ? $_POST['stg'] : "";
  $financial_status = isset($_POST['fin_sts']) ? $_POST['fin_sts'] : "";
  $cash_range_req = isset($_POST['cash_range_req']) ? $_POST['cash_range_req'] : "0";
  $created_by = $_SESSION['ERP_SESS_ID'];
 if ($financial_status == '1' && $cash_range_req == '1') {
    $cntminamt = count($_POST['minamt']);
    $dltapmatrix = mysqli_query($con, "UPDATE `module_approval_matrix_details` SET `status` = '0' WHERE  `parent_id` = '$parent_id'");
    if ($dltapmatrix) {
      $dltempdtls = mysqli_query($con, "UPDATE `module_approval_employee_details` SET `status` = '0' WHERE `main_parent_id` = '$parent_id'");
      if ($dltempdtls) {
    for ($j = 0; $j < $cntminamt; $j++) {
      $minamt = isset($_POST['minamt'][$j]) ? $_POST['minamt'][$j] : "0";
      $maxamt = isset($_POST['maxamt'][$j]) ? $_POST['maxamt'][$j] : "0";
          $ind = $j + 1;
          $stageid = $_POST['cincid'][$j];
          $stagenoarray = $_POST['cashstage_no' . $stageid];
          //  print_r($_POST['cashstage_no51']);
          if (empty($_POST['cashstage_no' . $stageid])) {
            continue;
          } else {
            $missing = array();
            for ($i = 1; $i < max($stagenoarray); $i++) {
              if (!in_array($i, $stagenoarray)) {
                $missing[] = $i;
              }
            }
            foreach (array_count_values($stagenoarray) as $key => $val) {
              if ($val > 1) $result[] = $val;   //Push the key to the array since the value is more than 1
              // echo $val;
            }
            $arrayp = $_POST['cashabbr' . $stageid];
            foreach (array_keys($arrayp, 'IN') as $keyp) {
              unset($arrayp[$keyp]);
            }
            $duppos = array_count_values($arrayp);
            $total_duplicatespos = 0;
            foreach ($duppos as $keypos => $countpos) {
              if ($countpos > 1) {
                $total_duplicatespos = $total_duplicatespos + 1;
              }
            }
            $missingcnt = count($missing);
            $duplcnt = count($result);
            if ($missingcnt > 0 || $duplcnt > 0) {
              $return = 2;
              $nxtdltapmatrix = mysqli_query($con, "UPDATE `module_approval_matrix_details` SET `status` = '1' WHERE `parent_id` = '$parent_id'");
              if ($nxtdltapmatrix) {
                $nxtdltempdtls = mysqli_query($con, "UPDATE `module_approval_employee_details` SET `status` = '1' WHERE `main_parent_id` = '$parent_id'");
              }
            } elseif ($total_duplicatespos > 0) {
              $return = 3;
              $nxtdltapmatrix = mysqli_query($con, "UPDATE `module_approval_matrix_details` SET `status` = '1' WHERE  `parent_id` = '$parent_id'");
              if ($nxtdltapmatrix) {
                $nxtdltempdtls = mysqli_query($con, "UPDATE `module_approval_employee_details` SET `status` = '1' WHERE `main_parent_id` = '$parent_id'");
              }
            } else {
               $cntapproval = count($_POST['cashaproval_stage' . $stageid]);
              for ($z = 0; $z < $cntapproval; $z++) {
                $ninc = $z + 1;
                $nstageid = $ind . $ninc;
                $stage_no = $_POST['cashstage_no' . $stageid][$z];
                $cashaproval_stage = isset($_POST['cashaproval_stage' . $stageid][$z]) ? $_POST['cashaproval_stage' . $stageid][$z] : " ";
                $cashis_fixed = isset($_POST['cashis_fixed' . $stageid][$z]) ? $_POST['cashis_fixed' . $stageid][$z] : " ";
                $cashabbr = isset($_POST['cashabbr' . $stageid][$z]) ? $_POST['cashabbr' . $stageid][$z] : " ";
                $cashmessage = isset($_POST['cashmessage' . $stageid][$z]) ? $_POST['cashmessage' . $stageid][$z] : " ";
                $cashtat = isset($_POST['cashtat' . $stageid][$z]) ? $_POST['cashtat' . $stageid][$z] : " ";
                if (!empty($_POST['cashis_parallel' . $stageid][$z])) {
                  $is_parallel = $_POST['cashis_parallel' . $stageid][$z];
                } else {
                  $is_parallel = 0;
                }
                $created_on = date('Y-m-d H:i:s');
                $insemp = mysqli_query($con, "INSERT INTO module_approval_matrix_details (parent_id,stage_no,stage,emp_type,empid,remarks,tat,status,min_amt,max_amt,is_fixed,is_parallel,created_on,created_by) VALUES ('$parent_id','$stage_no','$cashaproval_stage','$cashabbr','0','$cashmessage','$cashtat','1','$minamt','$maxamt','$cashis_fixed','$is_parallel','$created_on','$created_by')");
                $dtls_instid = $con->insert_id;
                if ($insemp) {
                  $cashapprvemp = 'cashapprvemp' . $stageid . $ninc; 
                  $cntempdtl = count($_POST[$cashapprvemp]); 
                  for ($k = 0; $k < $cntempdtl; $k++) {
                    $empnm = mysqli_real_escape_string($con, $_POST[$cashapprvemp][$k]);
                    $insemp = mysqli_query($con, "INSERT INTO `module_approval_employee_details` (`main_parent_id`,`parent_id`, `stage_id`, `stage_name`, `emp_id` , `status`) VALUES ('$parent_id','$dtls_instid', '$stage_no', '$cashaproval_stage', '$empnm', '1')");
                  }
                  $updtempdtls = mysqli_query($con, "UPDATE `module_approval_matrix` SET `audit_req`='$audit_req',`priority_req`='$priority_req',`final_stage_req`='$final_stage_req',`financial_status`='$financial_status',`cash_range_req`='$cash_range_req',`organisation`='$organisation' WHERE id = '$parent_id'");
                  if ($updtempdtls) {
                    $dltapmatrix = mysqli_query($con, "DELETE FROM `module_approval_matrix_details` WHERE  `parent_id` = '$parent_id' AND status = '0'");
                    if ($dltapmatrix) {
                      $dltempdtls = mysqli_query($con, "DELETE FROM `module_approval_employee_details` WHERE `main_parent_id` = '$parent_id' AND status = '0'");
                      if ($dltempdtls) {
                        $return = 1;
                      }
                    }
                  }
                } else {
                  $return = 0;
                }
              }
            }
          }
        }
      }
    }
    echo $return;
  }else {
    $stagenoarray = $_POST['stage_no'];
    $dupstage = array_count_values($_POST['stage_no']);
    $total_duplicates = 0;
    foreach ($dupstage as $key => $count) {
      if ($count > 1) {
        $total_duplicates = $total_duplicates + 1;
      }
    }
    $arrayp = $_POST['abbr'];
    foreach (array_keys($arrayp, 'IN') as $keyp) {
      unset($arrayp[$keyp]);
    }
    $duppos = array_count_values($arrayp);
    $total_duplicatespos = 0;
    foreach ($duppos as $keypos => $countpos) {
      if ($countpos > 1) {
        $total_duplicatespos = $total_duplicatespos + 1;
      }
    }
    for ($i = 1; $i < max($stagenoarray); $i++) {
      if (!in_array($i, $stagenoarray)) {
        $missing[] = $i;
      }
    }
    $missingcnt = count($missing);
    if ($missingcnt > 0) {
      $return = "The stage number is not in a sequence";
    } else if ($total_duplicates > 0) {
      $return = "Duplicate Stage Not Allowed";
    } else if ($total_duplicatespos > 0) {
      $return = "Duplicate Position Not Allowed";
    } else {
      $dltapmatrix = mysqli_query($con, "DELETE FROM module_approval_matrix_details WHERE parent_id = '$parent_id'");
      $dltempdtls = mysqli_query($con, "DELETE FROM module_approval_employee_details WHERE main_parent_id = '$parent_id'");
      $dltempdtls = mysqli_query($con, "UPDATE module_approval_matrix SET audit_req='$audit_req',priority_req='$priority_req',final_stage_req='$final_stage_req',financial_status='0',cash_range_req='0',`organisation`='$organisation' WHERE id = '$parent_id'");
      $cntemp = count($_POST['aproval_stage']);
      for ($j = 0; $j < $cntemp; $j++) {
        $nstageid = $j + 1;
        $stage_name = $_POST['aproval_stage'][$j];
        $stage_no = $_POST['stage_no'][$j];
        $stageid = $_POST['incid'][$j];
        $abbr = $_POST['abbr'][$j];
        $message = $_POST['message'][$j];
        $tat = $_POST['tat'][$j];
        $time = $_POST['time'][$j];
        $minamt = isset($_POST['minamt'][$j]) ? $_POST['minamt'][$j] : "0";
        $maxamt = isset($_POST['maxamt'][$j]) ? $_POST['maxamt'][$j] : "0";
        $is_fixed = $_POST['is_fixed'][$j];
        if (!empty($_POST['is_parallel'][$j])) {
          $is_parallel = $_POST['is_parallel'][$j];
        } else {
          $is_parallel = 0;
        }
        $created_on = date('Y-m-d H:i:s');
        if (!isset($stage_no)) {
          continue;
        } else {
          $insemp = mysqli_query($con, "INSERT INTO module_approval_matrix_details (parent_id,stage_no, stage,emp_type,empid,remarks,tat,status,min_amt,max_amt,is_fixed,is_parallel,created_on,created_by) VALUES ('$parent_id','$stage_no','$stage_name','$abbr','0','$message','$tat','1','0','0','$is_fixed','$is_parallel','$created_on','$created_by')");
          $dtls_instid = $con->insert_id;
          if ($insemp) {
            $apprvemp = 'apprvemp' . $stageid;
            $cntempdtl = count($_POST[$apprvemp]); 
            for ($k = 0; $k < $cntempdtl; $k++) {
              $empnm = mysqli_real_escape_string($con, $_POST[$apprvemp][$k]);
              $insemp = mysqli_query($con, "INSERT INTO module_approval_employee_details (main_parent_id,parent_id, stage_id, stage_name, emp_id , status) VALUES ('$parent_id','$dtls_instid', '$stage_no', '$stage_name', '$empnm','1')");
            }
            $return = 1;
          } else {
            $return = 0;
          }
        }
      }
    }
    echo $return;
  }
}
?>