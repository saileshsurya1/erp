<?php
// File name for the CSV
$filename = "sofactorylist_report_material.csv";

// Set headers to trigger download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");

// Include necessary files
require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');

// Suppress error reporting
error_reporting(E_ALL);

// Open the file for writing
$file = fopen($filename, "w");

// Define column headers
$lineData = array("SL.NO", "CREATED BY", "DATE","DO NO", "SO NO","CUSTOMER","FACTORY","STATUS", "MATERIAL", "HSN", "QUANTITY", "UOM", "DO ISSUE(Total)", "DO QTY","DISP", "QTY APPROVE");
fputcsv($file, $lineData);

// Check if so_type is set
if (isset($_POST['factory_DO_material'])) {

   $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,d.`factory_name`  FROM `crmwtp_solist` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p,crmwtp_factory d WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`customer_id`=p.`customer` AND x.`factory` = d.`id` AND x.`status`='1'  AND x.`so_status`='1' and x.`po_no`=p.`po_no` ORDER BY x.`id` DESC");
    $result = mysqli_query($con, $query);

   $i = 1;
    while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 


        $date = date('d-m-Y', strtotime($fetch->date));
        // $pi_no = $fetch->pi_no;
        $do_no = $fetch->so_no;
        $fullname = $fetch->fullname;
        $companynm = $fetch->companynm;
        $so_no = $fetch->ref_id;
        $factory_name = $fetch->factory_name;


        $disp =$fetch->ref_id;
        $id=$fetch->id;
        $sql34 = "SELECT SUM(x.dispatch_qty) as total_disp FROM `crmwtp_dispatch_items` x ,crmwtp_dispatch_details y  WHERE x.`do_id`='$id'   and x.`dispatch_id`=y.`id` and y.dispatch_status!='2' ";
        $res34 = mysqli_query($con, $sql34);
        $row34 = mysqli_fetch_object($res34);

        $sql2 = "SELECT SUM(qty_apprv) as total_issue FROM `crmwtp_soitems`  WHERE so_id='$id'  ";
        $res2 = mysqli_query($con, $sql2);
        $row2 = mysqli_fetch_object($res2);
        $pending=$row2->total_issue-$row34->total_disp;
         if($row34->total_disp==0) {
            $status = 'Pending';
          } 
          else if($row34->total_disp>0)
          {
            if($pending==0)
            {
              $status = 'Complete';
            }
            else{
                $status = 'In progress';
            }
           
          }

          $po_no=$fetch->po_no;
          $ref_id=$fetch->ref_id;
          $soid=$fetch->id;
          $cusid=$fetch->customer_id;
          $result2 = mysqli_query($con,"SELECT x.*,c.*,m.`model_name`,s.`qty_apprv` FROM `crmwtp_po_details` x,crmwtp_po_items c,crmwtp_product_details m, crmwtp_soitems s  WHERE  x.`po_no`=s.`po_no` AND x.`status`='1'  AND c.`po_id`=x.`id` AND c.`material_id`=m.`id` and s.`material_id`=m.`id` AND x.`customer`='$cusid' and s.`so_id`='$soid' ORDER BY x.`id` DESC ");

          
          while ($row3 = mysqli_fetch_object($result2)) {

            $matid=$row3->material_id;
            $sql2 = "SELECT SUM(x.qty_apprv) as total_issue FROM `crmwtp_soitems` x, crmwtp_solist y  WHERE x.`po_no`='$po_no' and x.material_id='$matid' and x.so_id='$soid' and y.id=x.so_id  and y.so_status!='2' ";
            $res2 = mysqli_query($con, $sql2);
            $row2 = mysqli_fetch_object($res2);
          
            $sql34 = "SELECT SUM(x.dispatch_qty) as total_disp FROM `crmwtp_dispatch_items` x,crmwtp_dispatch_details y  WHERE x.`do_id`='$soid' and x.`dispatch_id`=y.`id` and x.material_id='$matid'  and y.dispatch_status!='2' ";
            $res34 = mysqli_query($con, $sql34);
            $row34 = mysqli_fetch_object($res34);

            $slno = $i++;
            $m_name=$row3->model_name;
            $hsn = $row3->hsn;
            $qty = $row3->qty;
            $uom = $row3->uom;
            $total_issue = $row2->total_issue;
            $do_qty = $row3->qty_apprv;
            $qty_disp = $row34->total_disp;
            $pending=$row3->qty_apprv-$row34->total_disp;
              
              $lineData = [$slno, $fullname, $date,$do_no, $so_no,$companynm,$factory_name,$status, $m_name, $hsn, $qty, $uom, $total_issue, $do_qty, $qty_disp,$pending];
              fputcsv($file, $lineData);
          }
    }

}

// Close the file
fclose($file);

// Output the file to the browser
readfile($filename);

// Delete the file
unlink($filename);
exit();
?>
