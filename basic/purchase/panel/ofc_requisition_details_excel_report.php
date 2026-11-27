<?php
    $filename = "ofc_requisition_report.csv";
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
        $sub_bms = isset($_GET['sub_bms']) ? $_GET['sub_bms'] : '';
        $organisation = isset($_GET['organisation']) ? $_GET['organisation'] : '';
        $altbsurch = isset($_GET['altbsurch']) ? $_GET['altbsurch'] : '';

        if(isset($_GET['query'])){
          $query = $_GET['query'];
        }
        if(isset($_GET['action'])){
          $action = $_GET['action'];
        }

        if($action){
          $lineData = array("Sl.No.","Req No","Req Date","Project Name","Sub Project","Organisation","Billing Milestone","Billing Address","Shipping Address","Contact Person","Contact No","Contact Address","Site Name","Total value","Placed By","Approval Date","Approved By","Material Name","UOM","Specs","Qty","Unit Price","Total Amount","GST %","Total GST","Total Value","Total BOM Qty","Total Req Qty","Total Pend Qty");
        } else {
          $lineData = array("Sl.No.","Req No","Req Date","Project Name","Sub Project","Organisation","Billing Milestone","Total value","Placed By","Approval Date","Approved By");
        }
        fputcsv($file, $lineData);
        
        // if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
        //   $query .= " AND x.`created_on` BETWEEN '$newfrmDate' AND '$newtoDate'";
        // } else if ($newfrmDate !== 'null') {
        //     $query .= " AND x.`created_on` LIKE '%$newfrmDate%'";
        // } else if ($newtoDate !== 'null') {
        //     $query .= " AND x.`created_on` LIKE '%$newtoDate%'";
        // }

        if ($newfrmDate != '' && $newtoDate != '') {
          $query .= " AND x.`created_on` BETWEEN '$newfrmDate' AND '$newtoDate'";
        } else if ($newfrmDate != '') {
            $query .= " AND x.`created_on` LIKE '%$newfrmDate%'";
        } else if ($newtoDate != '') {
            $query .= " AND x.`created_on` LIKE '%$newtoDate%'";
        }
 
       if ($reqno != '') {
          $query .= " AND x.`reqno` LIKE '%" . $reqno . "%'";
       }
       if ($placed_by != '') {
          $query .= " AND x.placed_by = '" . $placed_by . "'";
       }
       if ($pname != '') {
          $query .= " AND y.project_name = '" . $pname . "'";
       }
       if ($spname != '') {
          $query .= " AND x.sp_id = '" . $spname . "'";
       }
       if ($sub_bms != '') {
          $query .= " AND e.sub_bms LIKE '%" . $sub_bms . "%'";
       }
       if ($organisation != '') {
          $query .= " AND o.`id` = '" . $organisation . "'";
       }
 
       if ($altbsurch != "") {
          $query .= " AND ( date(x.`created_on`) LIKE '%" . $altbsurch . "%' OR  x.`reqno` LIKE '%" . $altbsurch . "%' OR c.`pname` LIKE '%" . $altbsurch . "%' OR d.`spname` LIKE '%" . $altbsurch . "%' OR e.`sub_bms` LIKE '%" . $altbsurch . "%' OR b.`fullname` LIKE '%" . $altbsurch . "%' OR o.`organisation` LIKE '%" . $altbsurch . "%')";
       }
       if($action){
        $grp_by = " GROUP BY x.`unique_id`, ymat.`material_name`";
        $query .= $grp_by;
       }
       $sortby = " ORDER BY x.`id` DESC";
        $query .= $sortby;
        // echo $query;exit;
        $result = mysqli_query($con,$query);
       if ($action) {
        $i=1;
        while ($fetch = mysqli_fetch_object($result)){
            $sql_fetchs = mysqli_query($con,"SELECT SUM(`total_value`) as tlvlu FROM `prj_requisition_bom` WHERE `unique_id` ='$fetch->unique_id' AND `status`='1'");
            $tftch = mysqli_fetch_object($sql_fetchs);
            $slno = $i;     
            $reqno = $fetch->reqno;
            $req_date = date("d/m/Y", strtotime($fetch->req_date));
            $pname = $fetch->pname;
            $spname = $fetch->spname;
            $organisation = $fetch->organisation;
            $billing_address = trim($fetch->billing_address);
            $shipping_address = trim($fetch->shipping_address);
            $contact_person = $fetch->cntperson;
            $req_phone = $fetch->req_phone;
            $req_address = $fetch->req_address;
            $site_nm = mysqli_query($con,"SELECT y.`site_name` FROM `prj_requisition` x, `prj_requisition_sites` y WHERE x.`id` = $fetch->req_id AND x.`unique_id` = y.`unique_id` group by y.`site_name`  ");
            $site_names = [];
            while ($ftch_sitenm = mysqli_fetch_object($site_nm)) {
                $site_names[] = $ftch_sitenm->site_name;
            }
            $site = '';
            foreach ($site_names as $site_name) {
                $site .= $site_name . ', ';
            }
            $site = rtrim($site, ', ');
            $sub_bms = $fetch->sub_bms;
            $tlvlu = number_format($tftch->tlvlu, 2);
            $placeby = $fetch->placeby;
            $created_on = date("d/m/Y h:i A", strtotime($fetch->created_on));
            $fullname = $fetch->fullname;

            $material_name = $fetch->material_name;
            $muom = $fetch->muom;
            $specs = ($fetch->specs) ? $fetch->specs : 0;
            $uom = $fetch->fnl ." " .$fetch->uom;
            $unit_price = $fetch->unit_price;
            $tlamt = $fetch->tlamt;
            $gst = isset($fetch->gst) && $fetch->gst ? $fetch->gst . " %" : "0 %";
            $tlgst = round($fetch->tlgst, 2);
            $tlvlu = $fetch->tlvlu;
            $total_bom_qty = $fetch->total_bom_qty;
            $total_req_qty = $fetch->total_req_qty;
            $total_pend_qty = $fetch->total_pend_qty;

            // Write to CSV
            $lineData = array($slno,$reqno,$req_date,$pname,$spname,$organisation,$sub_bms,$billing_address,
            $shipping_address,$contact_person,$req_phone,$req_address,$site,$tlvlu,$placeby,$created_on,$fullname,$material_name,$muom,$specs,$uom,$unit_price,$tlamt,$gst,$tlgst ,$tlvlu,$total_bom_qty,$total_req_qty,$total_pend_qty);
            fputcsv($file, $lineData);
            $i++;
        }
       } else {
        $i=1;
        while ($fetch = mysqli_fetch_object($result)){
            $sql_fetchs = mysqli_query($con,"SELECT SUM(`total_value`) as tlvlu FROM `prj_requisition_bom` WHERE `unique_id` ='$fetch->unique_id' AND `status`='1'");
            $tftch = mysqli_fetch_object($sql_fetchs);
            $slno = $i;     
            $reqno = $fetch->reqno;
            $req_date = date("d/m/Y", strtotime($fetch->req_date));
            $pname = $fetch->pname;
            $spname = $fetch->spname;
            $organisation = $fetch->organisation;
            $sub_bms = $fetch->sub_bms;
            $tlvlu = number_format($tftch->tlvlu, 2);
            $placeby = $fetch->placeby;
            $created_on = date("d/m/Y h:i A", strtotime($fetch->created_on));
            $fullname = $fetch->fullname;
            
            // Write to CSV
            $lineData = array($slno,$reqno,$req_date,$pname,$spname,$organisation,$sub_bms,$tlvlu,$placeby,$created_on,$fullname);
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