<?php require_once ('config.php'); ?>

<?php 
if (session_id() == ""){
    session_start();
}?>
<?php
   $sessionid = $_SESSION['ERP_SESS_ID'];
   $userData = mysqli_fetch_object(mysqli_query($con, "SELECT `role` FROM `mstr_emp` WHERE `id`='$sessionid'"));

   $emp = [];
   $ex_type = [];
   $step = [];
   if ($userData->role != 0) {
      $empoye_depart = mysqli_query($con, "SELECT * FROM `department_assign` WHERE `userID`=$sessionid");
      while ($empda = mysqli_fetch_object($empoye_depart)) {
         $emp[] = $empda->departments;
         if ($empda->ex_type == 1) {
            $ex_type[$empda->departments]['inputer'] = $empda->ex_type;
         } elseif ($empda->ex_type == 2) {
            if ($empda->step != 0) {
               $ex_type[$empda->departments]['approver'][] = $empda->step;
            }
         }
      }
      $empdepartments = mysqli_query($con, "SELECT * FROM `employee_department` WHERE `userID`='$sessionid'");
      while ($empdepartment = mysqli_fetch_object($empdepartments)) {
         $emp[] = $empdepartment->Departments;
      }
      $Forwaded_data = mysqli_query($con, "SELECT * FROM `forwarded_data` WHERE `Forward_To_id`='$sessionid' AND `status`='0'");

      $storeapprove = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(*) FROM `store_issue_approved_material` WHERE `recived_by`='$sessionid' AND `status`='0'"));
      while ($f_data = mysqli_fetch_object($Forwaded_data)) {
         $ex_type[$f_data->DepartmentID]['Forward'] = [1, 2, 3];
      }
   } else {
      $departments = mysqli_query($con, "SELECT * FROM `departments`");
      while ($dasss = mysqli_fetch_object($departments)) {
         $emp[] = $dasss->id;
      }
      $ex_type = [1, 2];
      $step = [0, 1, 2, 3];
   }

   // Store values in session
   $_SESSION['Department'] = array_unique($emp);
   $_SESSION['EXT'] = $ex_type;
   $_SESSION['STEP'] = $step;

?>

<?php
   $Department = $_SESSION['Department'];
   $EXT = $_SESSION['EXT'];
   $STEP = $_SESSION['STEP'];
   $user_id = $_SESSION['ERP_SESS_ID'];
   $FACTORY = $MATERIAL_MNG = $RAW_MATERIAL = $FINISHED_GOOD = $BOM = $PROCUCT_PLANNING = $Production_Process = $procurement_request = $store_requisition_count = $total_count_issue = $production_count = '';
   //Factory approval count start
   $conditions = [];
   $factory_data = "SELECT factory_address_details.* FROM factory_address_details";
   if (isset($EXT[1]['Forward']) && isset($EXT[1]['approver'])) {

      $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[1]['approver']) . "))";
      $conditions[] = "id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0 AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1)";
   } elseif (isset($EXT[1]['Forward'])) {
      $conditions[] = "Forward_Status = 1";
      $conditions[] = "id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0 AND (Approve_status IS NULL OR Approve_status = 'FORWARD'))";
   } elseif (isset($EXT[1]['approver'])) {
      $conditions[] = "Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[1]['approver']) . ")";
   }
   if (!empty($conditions)) {
      $factory_data .= " WHERE " . implode(" OR ", $conditions);
      $factory_data .= " ORDER BY id DESC";
      $result = mysqli_query($con, $factory_data);
      if (!$result) {
         die("Query failed: " . mysqli_error($con));
      }
       'FACTORY - ' . $FACTORY = mysqli_num_rows($result) . ' <br> ';
   } else {
       'FACTORY - ' . $FACTORY = 0 . ' <br> ';
   }

   //Factory approval count end

   //Material Management approval count start
   $conditions = [];
   $material_mng_data = "SELECT * FROM materialmanagement_add_material";

   if (isset($EXT[4]['Forward']) && isset($EXT[4]['approver'])) {
      $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[4]['approver']) . "))";
      $conditions[] = "id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0 AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1)";
   } elseif (isset($EXT[4]['Forward'])) {
      $conditions[] = "Forward_Status = 1";
      $conditions[] = "id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0 AND (Approve_status IS NULL OR Approve_status = 'FORWARD'))";
   } elseif (isset($EXT[4]['approver'])) {
      $conditions[] = "Approve_status IS NULL AND Forward_Status = 0 AND status = 0 AND Approve_Step IN (" . implode(',', $EXT[4]['approver']) . ")";
   }

   if (!empty($conditions)) {
      $material_mng_data .= " WHERE " . implode(' OR ', $conditions);
      $material_mng_data .= " ORDER BY id DESC";
      $result = mysqli_query($con, $material_mng_data);
      if (!$result) {
         die("Query failed: " . mysqli_error($con));
      }
       'MATERIAL_MNG - ' . $MATERIAL_MNG = mysqli_num_rows($result) . '<br>';
   } else {
       'MATERIAL_MNG - ' . $MATERIAL_MNG = 0 . ' <br> ';
   }

   //Material Management approval count end

   //Raw Material approval count strat
   $conditions = [];
   $rawmat_data_query = "SELECT * FROM rawmaterial_stock";
   if (isset($EXT[6]['Forward']) && isset($EXT[6]['approver'])) {

      $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[6]['approver']) . "))";
      $conditions[] = "id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0 AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1)";
   } elseif (isset($EXT[6]['Forward'])) {

      $conditions[] = "Forward_Status = 1 AND id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0 AND (Approve_status IS NULL OR Approve_status = 'FORWARD'))";
   } elseif (isset($EXT[6]['approver'])) {

      $conditions[] = "Approve_status IS NULL AND Forward_Status = 0 AND status = 0 AND Approve_Step IN (" . implode(',', $EXT[6]['approver']) . ")";
   }

   if (!empty($conditions)) {
      $rawmat_data_query .= " WHERE " . implode(' OR ', $conditions);
      $rawmat_data_query .= " ORDER BY id DESC";
      $result = mysqli_query($con, $rawmat_data_query);
      if (!$result) {
         die("Query failed: " . mysqli_error($con));
      }
       'Raw Material - ' . $RAW_MATERIAL = mysqli_num_rows($result) . '<br>';
   } else {
       'Raw Material - ' . $RAW_MATERIAL = 0 . ' <br> ';
   }
   //Raw Material approval count end

   //Finished Good approval count start
   $conditions = [];
   $finished_good_data_query = "SELECT * FROM productcategories_add_product";

   if (isset($EXT[5]['Forward']) && isset($EXT[5]['approver'])) {
      $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[5]['approver']) . "))";

      $conditions[] = "id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0 AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1)";
   } elseif (isset($EXT[5]['Forward'])) {
      $conditions[] = "Forward_Status = 1 AND id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0 AND (Approve_status IS NULL OR Approve_status = 'FORWARD'))";
   } elseif (isset($EXT[5]['approver'])) {
      $conditions[] = "Approve_status IS NULL AND Forward_Status = 0 AND status = 0 AND Approve_Step IN (" . implode(',', $EXT[5]['approver']) . ")";
   }

   if (!empty($conditions)) {
      $finished_good_data_query .= " WHERE " . implode(' OR ', $conditions);
      $finished_good_data_query .= " ORDER BY id DESC";
      $result = mysqli_query($con, $finished_good_data_query);
      if (!$result) {
         die("Query failed: " . mysqli_error($con));
      }
       'Finished Good - ' . $FINISHED_GOOD = mysqli_num_rows($result) . '<br>';
   } else {
       'Finished Good - ' . $FINISHED_GOOD = 0 . ' <br> ';
   }
   //Finished Good approval count end

   //bom approval count start
   $conditions = [];
   $bom_data_query = "SELECT * FROM bom";
   if (isset($EXT[11]['Forward']) && isset($EXT[11]['approver'])) {

      $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[11]['approver']) . "))";
      $conditions[] = "id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0 AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1)";
   } elseif (isset($EXT[11]['Forward'])) {
      $conditions[] = "Forward_Status = 1 AND id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0 AND (Approve_status IS NULL OR Approve_status = 'FORWARD'))";
   } elseif (isset($EXT[11]['approver'])) {
      $conditions[] = "Approve_status IS NULL AND Forward_Status = 0 AND status = 0 AND Approve_Step IN (" . implode(',', $EXT[11]['approver']) . ")";
   }

   if (!empty($conditions)) {
      $bom_data_query .= " WHERE " . implode(' OR ', $conditions);
      $bom_data_query .= " ORDER BY id DESC";
      $result = mysqli_query($con, $bom_data_query);
      if (!$result) {
         die("Query failed: " . mysqli_error($con));
      }
       'BOM - ' . $BOM = mysqli_num_rows($result) . '<br>';
   } else {
       'BOM - ' . $BOM = 0 . ' <br> ';
   }
   //bom approval count End

   //PP Finished Good apprval count start
   $conditions = [];
   $joinConditions = [];
   $ppfinishedgood_sql = "SELECT * FROM ppfinishedgood";
   if (isset($EXT[7]['Forward']) && isset($EXT[7]['approver'])) {

      $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[7]['approver']) . "))";

      $subquery = "SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0";
      $joinConditions[] = "id IN ($subquery) AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1";

      $whereClause = implode(" OR ", array_merge($conditions, $joinConditions));
   } elseif (isset($EXT[7]['Forward'])) {
      $subquery = "SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0";
      $whereClause = "Forward_Status = 1 AND id IN ($subquery) AND (Approve_status IS NULL OR Approve_status = 'FORWARD')";
   } elseif (isset($EXT[7]['approver'])) {
      $conditions[] = "Approve_status IS NULL";
      $conditions[] = "Forward_Status = 0";
      $conditions[] = "status = 0";
      $conditions[] = "Approve_Step IN (" . implode(',', $EXT[7]['approver']) . ")";
      $whereClause = implode(" AND ", $conditions);
   }

   if (!empty($whereClause)) {
      $ppfinishedgood_sql .= " WHERE " . $whereClause;
      $ppfinishedgood_sql .= " ORDER BY id DESC";
      $result = mysqli_query($con, $ppfinishedgood_sql);
      if (!$result) {
         die("Query failed: " . mysqli_error($con));
      }
       'PROCUCT PLANNING - ' . $PROCUCT_PLANNING = mysqli_num_rows($result) . '<br>';
   } else {
       'PROCUCT PLANNING - ' . $PROCUCT_PLANNING = 0 . ' <br> ';
   }
   //PP Finished Good apprval count end

   //Production Process approval count start
   $conditions = [];
   $production_process_data_query = "SELECT * FROM production_process";

   if (isset($EXT[19]['Forward']) && isset($EXT[19]['approver'])) {

      $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[19]['approver']) . ")) OR (id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1)";
   } elseif (isset($EXT[19]['Forward'])) {

      $conditions[] = "Forward_Status = 1 AND id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD')";
   } elseif (isset($EXT[19]['approver'])) {

      $conditions[] = "Approve_status IS NULL AND Forward_Status = 0 AND status = 0 AND Approve_Step IN (" . implode(',', $EXT[19]['approver']) . ")";
   }
   if (!empty($conditions)) {
      $production_process_data_query .= " WHERE " . implode(' OR ', $conditions);
      $production_process_data_query .= " ORDER BY id DESC";
      $result = mysqli_query($con, $production_process_data_query);
      if (!$result) {
         die("Query failed: " . mysqli_error($con));
      }
       'Production Process - ' . $Production_Process = mysqli_num_rows($result) . '<br>';
   } else {
       'Production Process - ' . $Production_Process = 0 . ' <br> ';
   }

   //Production Process approval count end

   //procurement Request approval count start
   $conditions = [];
   $procurement_request_data_query = "SELECT * FROM order_requirement_stock";

   if (isset($EXT[18]['Forward']) && isset($EXT[18]['approver'])) {
      $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[18]['approver']) . ")) OR (id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1)";
   } elseif (isset($EXT[18]['Forward'])) {
      $conditions[] = "Forward_Status = 1 AND id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD')";
   } elseif (isset($EXT[18]['approver'])) {
      $conditions[] = "Approve_status IS NULL AND Forward_Status = 0 AND status = 0 AND Approve_Step IN (" . implode(',', $EXT[18]['approver']) . ")";
   }

   if (!empty($conditions)) {
      $procurement_request_data_query .= " WHERE " . implode(' OR ', $conditions);
      $procurement_request_data_query .= " ORDER BY id DESC";

      // Execute the query
      $result = mysqli_query($con, $procurement_request_data_query);
      if (!$result) {
         die("Query failed: " . mysqli_error($con));
      }
       'procurement Request - ' . $procurement_request = mysqli_num_rows($result) . '<br>';
   } else {
       'procurement Request - ' . $procurement_request = 0 . ' <br> ';
   }
   //procurement Request approval count end

   // Store Requisition approval count start
   $conditions = [];
   $store_requisition_query = "SELECT * FROM store_requistion";

   if (isset($EXT[15]['Forward']) && isset($EXT[15]['approver'])) {
      $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[15]['approver']) . ")) OR (id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1)";
   } elseif (isset($EXT[15]['Forward'])) {
      $conditions[] = "Forward_Status = 1 AND id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD')";
   } elseif (isset($EXT[15]['approver'])) {
      $conditions[] = "Approve_status IS NULL AND Forward_Status = 0 AND status = 0 AND Approve_Step IN (" . implode(',', $EXT[15]['approver']) . ")";
   }

   if (!empty($conditions)) {
      $store_requisition_query .= " WHERE " . implode(' OR ', $conditions);
      $store_requisition_query .= " ORDER BY id DESC";

      $result = mysqli_query($con, $store_requisition_query);
      if (!$result) {
         die("Query failed: " . mysqli_error($con));
      }
       'Store Requisition - ' . $store_requisition_count = mysqli_num_rows($result) . '<br>';
   } else {
       'Store Requisition - ' . $store_requisition_count = 0 . '<br> ';
   }
   // Store Requisition approval count end

   // Store Issue approval count start
   $conditions = [];
   $store_issue_query = "SELECT sr.* FROM store_requistion sr LEFT JOIN store_issue_approved_material sim ON sr.id = sim.Store_Requistion_id WHERE sim.status = 0 AND sim.recived_by = $user_id GROUP BY sr.id";

   $result = mysqli_query($con, $store_issue_query);
   if ($result) {
      $total_count_issue = mysqli_num_rows($result);
       'Total Store Issue Approval Count - ' . $total_count_issue . '<br>';
   } else {
       'Total Store Issue Approval Count - ' . $total_count_issue = 0 . '<br> ';
   }
   if (!$result) {
      die("Query failed: " . mysqli_error($con));
   }


   // Store Issue approval count end

   //production approval count start
   $conditions = [];
   $production_query = "SELECT * FROM production";

   if (isset($EXT[17]['Forward']) && isset($EXT[17]['approver'])) {
      $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[17]['approver']) . ")) OR (id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1)";
   } elseif (isset($EXT[17]['Forward'])) {
      $conditions[] = "Forward_Status = 1 AND id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD')";
   } elseif (isset($EXT[17]['approver'])) {
      $conditions[] = "Approve_status IS NULL AND Forward_Status = 0 AND status = 0 AND Approve_Step IN (" . implode(',', $EXT[17]['approver']) . ")";
   }

   if (!empty($conditions)) {
      $production_query .= " WHERE " . implode(' OR ', $conditions);
      $production_query .= " ORDER BY id DESC";

      $result = mysqli_query($con, $production_query);
      if (!$result) {
         die("Query failed: " . mysqli_error($con));
      }
       'Production Count - ' . $production_count = mysqli_num_rows($result) . '<br>';
   } else {
       'Production Count - ' . $production_count = 0 . '<br> ';
   }
   //production approval count end


   //Serial Number approval count start
   $conditions = [];
   $serial_number_query = "SELECT * FROM factory_serial_numbers";

   if (isset($EXT[8]['Forward']) && isset($EXT[8]['approver'])) {
      $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[8]['approver']) . ")) OR (id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1)";
   } elseif (isset($EXT[8]['Forward'])) {
      $conditions[] = "Forward_Status = 1 AND id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD')";
   } elseif (isset($EXT[8]['approver'])) {
      $conditions[] = "Approve_status IS NULL AND Forward_Status = 0 AND status = 0 AND Approve_Step IN (" . implode(',', $EXT[8]['approver']) . ")";
   }

   if (!empty($conditions)) {
      $serial_number_query .= " WHERE " . implode(' OR ', $conditions);
      $serial_number_query .= " ORDER BY id DESC";

      $result = mysqli_query($con, $serial_number_query);
      if (!$result) {
         die("Query failed: " . mysqli_error($con));
      }
       'serial number Count - ' . $serial_number_count = mysqli_num_rows($result) . '<br>';
   } else {
       'serial number Count - ' . $serial_number_count = 0 . '<br> ';
   }
   
//Serial Number approval count end

   // not used
   // QC sample Testing count Start
   //    $qc_query = "SELECT * FROM qcfinishedgood WHERE status = 0";
   //    if (isset($EXT[9]['Forward']) && isset($EXT[9]['approver'])) {
   //       $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[9]['approver']) . ")) OR (id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1)";
   //    } elseif (isset($EXT[9]['Forward'])) {
   //       $conditions[] = "Forward_Status = 1 AND id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = $user_id AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD')";
   //    } elseif (isset($EXT[9]['approver'])) {
   //       $conditions[] = "Approve_status IS NULL AND Forward_Status = 0 AND status = 0 AND Approve_Step IN (" . implode(',', $EXT[9]['approver']) . ")";
   //    }

   //    if (!empty($conditions)) {
   //       $qc_query .= " AND (" . implode(' OR ', $conditions) . ")";
   //       $qc_query .= " ORDER BY id DESC";

   //       $result = mysqli_query($con, $qc_query);
   //       if (!$result) {
   //          die("Query failed: " . mysqli_error($con));
   //       }
   //        'QC Sample Testing Count - ' . $qc_count = mysqli_num_rows($result) . '<br>';
   //    } else {
   //        'QC Sample Testing Count - ' . $qc_count = '<br> ';
   //    }
   // QC sample Testing count end

   // Inventory Approval count start
   //    $inventory_query = "SELECT * FROM inventory_management WHERE status = 0";

   //    if (isset($EXT[14]['Forward']) && isset($EXT[14]['approver'])) {
   //       $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[14]['approver']) . ")) OR (id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = '$user_id' AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1)";
   //    } elseif (isset($EXT[14]['Forward'])) {
   //       $conditions[] = "Forward_Status = 1 AND id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = '$user_id' AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD')";
   //    } elseif (isset($EXT[14]['approver'])) {
   //       $conditions[] = "Approve_status IS NULL AND Forward_Status = 0 AND status = 0 AND Approve_Step IN (" . implode(',', $EXT[14]['approver']) . ")";
   //    }

   //    if (!empty($conditions)) {
   //       $inventory_query .= " AND (" . implode(' OR ', $conditions) . ")";
   //       $inventory_query .= " ORDER BY id DESC";

   //       $result = mysqli_query($con, $inventory_query);
   //       if (!$result) {
   //          die("Query failed: " . mysqli_error($con));
   //       }
   //        'Inventory Count - ' . $inventory_count = mysqli_num_rows($result) . '<br>';
   //    } else {
   //        'Inventory Count - ' . $inventory_count = '<br> ';
   //    }

   // Inventory Approval count end

   // samplefood approval count start

   //    $samplefood_query = "SELECT * FROM samplefreegood";
   //    $conditions = [];

   //    if (isset($EXT[10]['Forward']) && isset($EXT[10]['approver'])) {

   //       $conditions[] = "(Approve_status IS NULL AND Forward_Status = 0 AND Approve_Step IN (" . implode(',', $EXT[10]['approver']) . ")) OR (id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = '$user_id' AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD') AND Forward_Status = 1)";
   //    } elseif (isset($EXT[10]['Forward'])) {

   //       $conditions[] = "Forward_Status = 1 AND id IN (SELECT DataID FROM forwarded_data WHERE Forward_To_id = '$user_id' AND status = 0) AND (Approve_status IS NULL OR Approve_status = 'FORWARD')";
   //    } elseif (isset($EXT[10]['approver'])) {

   //       $conditions[] = "Approve_status IS NULL AND Forward_Status = 0 AND status = 0 AND Approve_Step IN (" . implode(',', $EXT[10]['approver']) . ")";
   //    }

   //    if (!empty($conditions)) {
   //       $samplefood_query .= " WHERE " . implode(' OR ', $conditions);
   //       $samplefood_query .= " ORDER BY id DESC";
   //       $result = mysqli_query($con, $samplefood_query);
   //       if (!$result) {
   //          die("Query failed: " . mysqli_error($con));
   //       }
   //        'Sample Food Count - ' . $samplefood_count = mysqli_num_rows($result) . '<br>';
   //    } else {
   //        'Sample Food Count - ' . $samplefood_count = '0  ';
   //    }
   // samplefood approval count end

   // function ttl_approval()
   // {
   //    global $FACTORY, $MATERIAL_MNG, $RAW_MATERIAL, $FINISHED_GOOD, $BOM, $PROCUCT_PLANNING, $Production_Process, $procurement_request, $store_requisition_count, $total_count_issue, $production_count, $serial_number_count;
   //    $totalMaterials = intval($FACTORY) + intval($MATERIAL_MNG) + intval($RAW_MATERIAL) + intval($FINISHED_GOOD) + intval($BOM) + intval($PROCUCT_PLANNING) + intval($Production_Process) + intval($procurement_request) + intval($store_requisition_count) + intval($total_count_issue) + intval($production_count) + intval($serial_number_count);
   //    return $totalMaterials;
   // }
   function ttl_approval() {
      global $Department, $FACTORY, $MATERIAL_MNG, $RAW_MATERIAL, $FINISHED_GOOD, $BOM, $PROCUCT_PLANNING, $Production_Process, $procurement_request, $store_requisition_count, $total_count_issue, $production_count, $serial_number_count;
  
      $departments = [
          1 => $FACTORY,
          4 => $MATERIAL_MNG,
          6 => $RAW_MATERIAL,
          5 => $FINISHED_GOOD,
          11 => $BOM,
          7 => $PROCUCT_PLANNING,
          19 => $Production_Process,
          18 => $procurement_request,
          15 => $store_requisition_count,
          16 => $total_count_issue,
          17 => $production_count,
          8 => $serial_number_count,
      ];
  
      $totalapprovals = 0;
  
      foreach ($Department as $dept) {
         if (isset($departments[$dept])) {
            $totalapprovals += intval($departments[$dept]);
         }
      }
  
      echo $totalapprovals;
  }
  ttl_approval();
?>