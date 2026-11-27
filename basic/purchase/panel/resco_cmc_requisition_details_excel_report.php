<?php
    $filename = "resco_cmc_requisition_report.csv";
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
        $altbsurch = isset($_GET['altbsurch']) ? $_GET['altbsurch'] : '';

        if(isset($_GET['query'])){
          $query = $_GET['query'];
        }
        if(isset($_GET['action'])){
          $action = $_GET['action'];
        }

        if($action){
          $lineData = array("Sl. No.","Req No","Req Date","Project Name","Sub Project","Organisation","Placed By","RESCO Shipping Address","RESCO Contact Person","RESCO Contact Number","RESCO Request Message","Status","ST Date","ST By","Material Name","Description","UOM","HSN","Quantity");
        } else {
          $lineData = array("Sl. No.","Req Date","RESCO PR No.","Project Name","Sub Project","Organisation","Placed By","Status","ST Date","ST By");
        }
        fputcsv($file, $lineData);
        
        if ($newfrmDate != '' && $newtoDate != '') {
          $query .= " AND x.`present_date` BETWEEN '$newfrmDate' AND '$newtoDate'";
        } else if ($newfrmDate != '') {
            $query .= " AND x.`present_date` LIKE '%$newfrmDate%'";
        } else if ($newtoDate != '') {
            $query .= " AND x.`present_date` LIKE '%$newtoDate%'";
        }
 
      if($reqno!=''){
        $query .= " AND x.`cmcpr_no` LIKE '%" . $reqno . "%'";
      } 
      if($placed_by!=''){
        $query .= " AND x.placed_by = '" . $placed_by . "'";
      }
      if($pname!=''){
        $query .= " AND x.project_id = '" . $pname . "'";
      }
      if($spname!=''){
        $query .= " AND x.subprj_id = '" . $spname . "'";
      }
      if($organisation!=''){
        $query .= " AND o.`id` = '" . $organisation . "'";
      }
      if ($altbsurch != "") {
        $query .= " AND ( date(x.`present_date`) LIKE '%" . $altbsurch . "%' OR  x.`rescopr_no` LIKE '%" . $altbsurch . "%' OR y.`pname` LIKE '%" . $altbsurch . "%' OR z.`spname` LIKE '%" . $altbsurch . "%' OR a.`fullname` LIKE '%" . $altbsurch . "%' OR o.`organisation` LIKE '%" . $altbsurch . "%')";
      }

      $sortby = " ORDER BY x.`id` DESC";
      $query .= $sortby;
      $result = mysqli_query($con,$query);
       if ($action) {
        $i=1;
        while ($fetch = mysqli_fetch_object($result)){
          // echo '<pre>';print_r($fetch);
            $slno = $i;     
            $req_date = date("d/m/Y", strtotime($fetch->present_date));
            $reqno = $fetch->rescopr_no;
            $pname = $fetch->pname;
            $spname = $fetch->spname;
            $organisation = $fetch->organisation;
            $placeby = $fetch->fullname;
            $status = $fetch->approval == 0 ? "Waiting For 1st stage Approval" : ($fetch->approval == 1 ? "Waiting For 2nd stage Approval" :($fetch->approval == 2 ? "Approved" : "Rejected"));
            $st_date = date('d/m/Y', strtotime($fetch->update_date));
            $st_by = $fetch->apprvBy;
            $shipping = $fetch->shipping;
            $contact_no = $fetch->contact_no;
            $c_prsn = $fetch->c_prsn;
            $message = $fetch->message;
            $material_name = $fetch->material_name;
            $description = $fetch->description;
            $uom = $fetch->uom;
            $hsn = $fetch->hsn;
            $qty = $fetch->qty;
          // Write to CSV
            $lineData = array($slno,$reqno,$req_date,$pname,$spname,$organisation,$placeby,$shipping,$c_prsn,$contact_no,$message,$status,$st_date,$st_by,$material_name,$description,$uom,$hsn,$qty);
            fputcsv($file, $lineData);
            $i++;
        }
       } else {
        $i=1;
        while ($fetch = mysqli_fetch_object($result)){
            $slno = $i;     
            $req_date = date("d/m/Y", strtotime($fetch->present_date));
            $reqno = $fetch->rescopr_no;
            $pname = $fetch->pname;
            $spname = $fetch->spname;
            $organisation = $fetch->organisation;
            $placeby = $fetch->fullname;
            $status = $fetch->approval == 0 ? "Waiting For 1st stage Approval" : ($fetch->approval == 1 ? "Waiting For 2nd stage Approval" :($fetch->approval == 2 ? "Approved" : "Rejected"));
            $st_date = date('d/m/Y', strtotime($fetch->update_date));
            $st_by = $fetch->apprvBy;
            // Write to CSV
            $lineData = array($slno,$req_date,$reqno,$pname,$spname,$organisation,$placeby,$status,$st_date,$st_by);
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