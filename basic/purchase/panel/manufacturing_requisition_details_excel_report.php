<?php
    $filename = "manufacturing_requisition_report.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv");
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');

        $file = fopen($filename, "w");

        $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
        $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
        $reqno = isset($_GET['reqno']) ? $_GET['reqno'] : '';
        $placed_by = isset($_GET['placed_by']) ? $_GET['placed_by'] : '';
        $pname = isset($_GET['pname']) ? $_GET['pname'] : '';
        $spname = isset($_GET['spname']) ? $_GET['spname'] : '';
        $organisation = isset($_GET['organisation']) ? $_GET['organisation'] : '';
        $bu = isset($_GET['bu']) ? $_GET['bu'] : '';
        $altbsurch = isset($_GET['altbsurch']) ? $_GET['altbsurch'] : '';

        if(isset($_GET['query'])){
          $query = $_GET['query'];
        }
        if(isset($_GET['action'])){
          $action = $_GET['action'];
        }

        if($action){
          $lineData = array("Sl.No.","Date","PR No","PR Type","Project Name","Sub Project","Organisation","Business Unit","Billing Address","Shipping Address","Contact Person","Contact No","Contact Address","Placed By","Approval Date","Material Name","UOM","HSN","Quantity","Unit Price","Total Amount","Total GST","Total Value");
        } else {
          $lineData = array("Sl.No.","Date","PR No","PR Type","Project Name","Sub Project","Organisation","Business Unit","Total Amount","Placed By","Approval Date");
        }
        fputcsv($file, $lineData);
        
        // if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
        //   $query .= " AND y.`created_at` BETWEEN '$newfrmDate' AND '$newtoDate'";
        // } else if ($newfrmDate !== 'null') {
        //   $query .= " AND y.`created_at` LIKE '%$newfrmDate%'";
        // } else if ($newtoDate !== 'null') {
        //   $query .= " AND y.`created_at` LIKE '%$newtoDate%'";
        // }
        
        if ($newfrmDate != '' && $newtoDate != '') {
          $query .= " AND y.`created_at` BETWEEN '$newfrmDate' AND '$newtoDate'";
        } else if ($newfrmDate != '') {
            $query .= " AND y.`created_at` LIKE '%$newfrmDate%'";
        } else if ($newtoDate != '') {
            $query .= " AND y.`created_at` LIKE '%$newtoDate%'";
        }
 
      if($reqno!=''){
        $query .= " AND y.`Stock_Order_No` LIKE '%".$reqno."%'";
      } 
      if($placed_by!=''){
      $query .= " AND y.userID = '".$placed_by."'";
      }
      if($pname!=''){
      $query .= " AND y.Unit_Name = '".$pname."'";
      }
      if($spname!=''){
        $query .= " AND y.Plant_Name = '".$spname."'";
      }
      if($organisation!=''){
        $query .= " AND o.`id` = '".$organisation."'";
      }
      if($bu!=''){
        $query .= " AND y.`BU_Name` = '".$bu."'";
      }
      if($altbsurch !=""){
        $query .= " AND ( date(y.`created_at`) LIKE '%".$altbsurch."%' OR  y.`Stock_Order_No` LIKE '%".$altbsurch."%' OR c.`pname` LIKE '%".$altbsurch."%' OR z.`spname` LIKE '%".$altbsurch."%' OR b.`fullname` LIKE '%".$altbsurch."%' OR o.`organisation` LIKE '%".$altbsurch."%' OR g.`unit_name` LIKE '%".$altbsurch."%')";
      } 
     
      $sortby = " ORDER BY y.`id` DESC";
      $query .= $sortby;
      // echo $query;exit;
      $result = mysqli_query($con,$query);
       if ($action) {
        $i=1;
        while ($fetch = mysqli_fetch_object($result)){
          // echo '<pre>';print_r($fetch);
            $slno = $i;     
            $req_date = date("d/m/Y", strtotime($fetch->cr_date));
            $reqno = $fetch->Stock_Order_No;
            $procurement_type = $fetch->procurement_type;
            $pname = $fetch->pname;
            $spname = $fetch->spname;
            $organisation = $fetch->organisation;
            $unit_name = $fetch->unit_name;
            $Total = number_format($fetch->tlamt, 2);
            $placeby = $fetch->placeby;
            $updated_at = date("d/m/Y h:i A", strtotime($fetch->updated_at));
            $c_prsn = $fetch->c_prsn;
            $billing_address = $fetch->billing_details;
            $shipping_address = $fetch->shiping_details;
            $contact_no = $fetch->phone;
            $contact_addrs = $fetch->delivery_address;
            $material_name = $fetch->material_name;
            $HSN_Code_Second = $fetch->HSN_Code_Second;
            $qty = $fetch->fnl;
            $uom = $fetch->UOM_Second;
            $Rate = $fetch->Rate;
            $tlgst = round($fetch->tlgst, 2);
            $tlvlu = round($fetch->tlvlu, 2);

          // Write to CSV
          $lineData = array($slno,$req_date,$reqno,$procurement_type,$pname,$spname,$organisation,$unit_name,$billing_address,$shipping_address,$c_prsn,$contact_no,$contact_addrs,$placeby,$updated_at,$material_name,$uom,$HSN_Code_Second,$qty,$Rate,$Total,$tlgst,$tlvlu);
          fputcsv($file, $lineData);
          $i++;
        }
       } else {
        $i=1;
        while ($fetch = mysqli_fetch_object($result)){

            $slno = $i;     
            $reqno = $fetch->Stock_Order_No;
            $req_date = date("d/m/Y", strtotime($fetch->created_at));
            $procurement_type = $fetch->procurement_type;
            $pname = $fetch->pname;
            $spname = $fetch->spname;
            $organisation = $fetch->organisation;
            $unit_name = $fetch->unit_name;
            $Total = number_format($fetch->Total, 2);
            $placeby = $fetch->placeby;
            $updated_at = date("d/m/Y h:i A", strtotime($fetch->updated_at));

          // Write to CSV
          $lineData = array($slno,$req_date,$reqno,$procurement_type,$pname,$spname,$organisation,$unit_name,$Total,$placeby,$updated_at);
          fputcsv($file, $lineData);
          $i++;
        }
       }
        
    fclose($file);
    readfile($filename);
     // deleting file
    unlink($filename);
    exit();

?>