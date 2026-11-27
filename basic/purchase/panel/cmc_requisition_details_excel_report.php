<?php
    $filename = "cmc_requisition_report.csv";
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
          $lineData = array("Sl. No.","Req No","Req Date","Project Name","Sub Project","Organisation","Placed By","Shipping Address","Contact Person","Contact Number","Approval Date","Approval Status","Material Name","UOM","HSN","Description","Quantity");
        } else {
          $lineData = array("Sl. No.","Req No","Req Date","Project Name","Sub Project","Organisation","Placed By","Approval Date","Approval Status");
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
        $query .= " AND ( date(x.`present_date`) LIKE '%" . $altbsurch . "%' OR  x.`cmcpr_no` LIKE '%" . $altbsurch . "%' OR y.`pname` LIKE '%" . $altbsurch . "%' OR z.`spname` LIKE '%" . $altbsurch . "%' OR a.`fullname` LIKE '%" . $altbsurch . "%' OR o.`organisation` LIKE '%" . $altbsurch . "%')";
      }
      $sortby = " ORDER BY x.`id` DESC";
      $query .= $sortby;
      $result = mysqli_query($con,$query);
       if ($action) {
        $i=1;
        while ($fetch = mysqli_fetch_object($result)){
          // echo '<pre>';print_r($fetch);
            $slno = $i;     
            $reqno = $fetch->cmcpr_no;
            $req_date = date("d/m/Y", strtotime($fetch->present_date));
            $pname = $fetch->pname;
            $spname = $fetch->spname;
            $organisation = $fetch->organisation;
            $placeby = $fetch->fullname;
            $created_on = date("d/m/Y", strtotime($fetch->update_date));
            $status = $fetch->approval == 0 ? "Pending" : ($fetch->approval == 1 ? "1st stage Approved" :($fetch->approval == 2 ? "Approved" : "Rejected"));
            $shipping = $fetch->shipping;
            $contact_no = $fetch->contact_no;
            $c_prsn = $fetch->c_prsn;
            $material_name = $fetch->material_name;
            $description = $fetch->description;
            $uom = $fetch->uom;
            $hsn = $fetch->hsn;
            $qty = $fetch->qty;
            // Write to CSV
            $lineData = array($slno,$reqno,$req_date,$pname,$spname,$organisation,$placeby,$shipping,$c_prsn,$contact_no,$created_on,$status,$material_name,$uom,$hsn,$description,$qty);
            fputcsv($file, $lineData);
            $i++;
        }
       } else {
        $i=1;
        while ($fetch = mysqli_fetch_object($result)){
            $slno = $i;     
            $reqno = $fetch->cmcpr_no;
            $req_date = date("d/m/Y", strtotime($fetch->present_date));
            $pname = $fetch->pname;
            $spname = $fetch->spname;
            $organisation = $fetch->organisation;
            $placeby = $fetch->fullname;
            $created_on = date("d/m/Y", strtotime($fetch->update_date));
            $status = $fetch->approval == 0 ? "Pending" : ($fetch->approval == 1 ? "1st stage Approved" :($fetch->approval == 2 ? "Approved" : "Rejected"));
            // Write to CSV
            $lineData = array($slno,$reqno,$req_date,$pname,$spname,$organisation,$placeby,$created_on,$status);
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