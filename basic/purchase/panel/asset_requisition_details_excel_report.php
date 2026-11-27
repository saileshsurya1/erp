<?php
    $filename = "asset_requisition_report.csv";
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
          $lineData = array("Sl. No.","Req Date","Req No","Project Name","Sub Project","Organisation","Placed By","Contact Person","Material Name","UOM","Description","Quantity");
        } else {
          $lineData = array("Sl. No.","Req Date","Req No","Project Name","Sub Project","Organisation","Placed By");
        }
        fputcsv($file, $lineData);
        
        // if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
        //   $query .= " AND date(x.`created_on`) BETWEEN '$newfrmDate' AND '$newtoDate'";
        // } else if ($newfrmDate !== 'null') {
        //     $query .= " AND date(x.`created_on`) = '$newfrmDate'";
        // } else if ($newtoDate !== 'null') {
        //     $query .= " AND date(x.`created_on`) = '$newtoDate";
        // }

        if ($newfrmDate != '' && $newtoDate != '') {
          $query .= " AND date(x.`created_on`) BETWEEN '$newfrmDate' AND '$newtoDate'";
        } else if ($newfrmDate != '') {
            $query .= " AND date(x.`created_on`) = '$newfrmDate'";
        } else if ($newtoDate != '') {
            $query .= " AND date(x.`created_on`) = '$newtoDate";
        }
 
      if($reqno!=''){
        $query .= " AND x.`aset_pr_no` LIKE '%" . $reqno . "%'";
      } 
      if($placed_by!=''){
        $query .= " AND x.req_by = '" . $placed_by . "'";
      }
      if($pname!=''){
        $query .= " AND x.project = '" . $pname . "'";
      }
      if($spname!=''){
        $query .= " AND x.sub_prj = '" . $spname . "'";
      }
      if($organisation!=''){
        $query .= " AND o.`id` = '" . $organisation . "'";
      }
      if ($altbsurch != "") {
        $query .= " AND ( date(x.`created_on`) LIKE '%" . $altbsurch . "%' OR  x.`aset_pr_no` LIKE '%" . $altbsurch . "%' OR y.`pname` LIKE '%" . $altbsurch . "%' OR z.`spname` LIKE '%" . $altbsurch . "%' OR a.`fullname` LIKE '%" . $altbsurch . "%' OR o.`organisation` LIKE '%" . $altbsurch . "%')";
      }
      $sortby = " ORDER BY x.`id` DESC";
      $query .= $sortby;
      $result = mysqli_query($con,$query);
       if ($action) {
        $i=1;
        while ($fetch = mysqli_fetch_object($result)){
          // echo '<pre>';print_r($fetch);
            $slno = $i;     
            $reqno = $fetch->aset_pr_no;
            $req_date = date("d/m/Y", strtotime($fetch->created_on));
            $pname = $fetch->pname;
            $spname = $fetch->spname;
            $organisation = $fetch->organisation;
            $placeby = $fetch->fullname;
            $c_prsn = $fetch->c_prsn;
            $material_name = $fetch->material_name;
            $description = $fetch->description;
            $uom = $fetch->uom;
            $qty = $fetch->qty;
          // Write to CSV
            $lineData = array($slno,$req_date,$reqno,$pname,$spname,$organisation,$placeby,$c_prsn,$material_name,$uom,$description,$qty);
            fputcsv($file, $lineData);
            $i++;
        }
       } else {
        $i=1;
        while ($fetch = mysqli_fetch_object($result)){
            $slno = $i;     
            $reqno = $fetch->aset_pr_no;
            $req_date = date("d/m/Y", strtotime($fetch->created_on));
            $pname = $fetch->pname;
            $spname = $fetch->spname;
            $organisation = $fetch->organisation;
            $placeby = $fetch->fullname;
          // Write to CSV
            $lineData = array($slno,$req_date,$reqno,$pname,$spname,$organisation,$placeby);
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