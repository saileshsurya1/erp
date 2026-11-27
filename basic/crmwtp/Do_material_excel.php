<?php
// File name for the CSV
$filename = "Do_material_Excel.csv";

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
$lineData = ["SL.NO", "CREATED BY", "DATE","DO NO", "SO NO","CUSTOMER","FACTORY","DO STATUS", "MATERIAL", "HSN", "QUANTITY", "UOM", "DO ISSUE", "QTY PENDING", "QTY APPROVE"];
fputcsv($file, $lineData);

// Check if so_type is set
if (isset($_POST['do_type'])) {

    $query = "SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,d.`factory_name` FROM `crmwtp_solist` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p,crmwtp_factory d  WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`customer_id`=p.`customer` AND x.`factory` = d.`id` AND x.`status`='1' AND p.`po_status`='1'  AND x.`po_no`=p.`po_no` ORDER BY x.`id` DESC";
    $result = mysqli_query($con, $query);

    $j = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $createdby = $fetch->fullname;
        $id = $fetch->id;
        $date = date('d-m-Y', strtotime($fetch->date));
        $do_no = $fetch->so_no;
        $so_no = $fetch->ref_id;
        $companynm = $fetch->companynm;
        $factory_name = $fetch->factory_name;
        if($fetch->so_status =='0'){
            $so_status = 'Pending';
        }else if($fetch->so_status =='1'){
             $so_status = 'Approved';
        }else if($fetch->so_status =='2'){
            $so_status = 'Rejected';
        }

        $po_no=$fetch->po_no;
        $soid=$fetch->id;
        $cusid=$fetch->customer_id;
        $result2 = mysqli_query($con,"SELECT x.*,c.*,m.`model_name`,s.`qty_apprv`,s.`so_id` as soid FROM `crmwtp_po_details` x,crmwtp_po_items c,crmwtp_product_details m, crmwtp_soitems s  WHERE  x.`po_no`=s.`po_no` AND x.`status`='1'  AND c.`po_id`=x.`id` AND c.`material_id`=m.`id` and s.`material_id`=m.`id` AND x.`customer`='$cusid' and s.`so_id`='$soid' ORDER BY x.`id` DESC ");

        $i = 1;
        while ($row3 = mysqli_fetch_object($result2)) {

            $matid=$row3->material_id;
            $soid=$row3->soid;
             $sql2 = "SELECT SUM(x.qty_apprv) as total_issue,x.qty_balance FROM `crmwtp_soitems` x, crmwtp_solist y  WHERE x.`po_no`='$po_no' and x.material_id='$matid' and x.so_id='$soid' and y.id=x.so_id  and y.so_status!=2  ";
              $res2 = mysqli_query($con, $sql2);
              $row2 = mysqli_fetch_object($res2);

            

            $slno = $j++;
            $emp_name = $createdby;

            $m_name=$row3->model_name;
            $hsn = $row3->hsn;
            $qty = $row3->qty;
            $uom = $row3->uom;

            $total_issue = $row2->total_issue;
            $qty_balance = $row2->qty_balance;
            $qty_apprv = $row3->qty_apprv;
            
            $lineData = [$slno, $emp_name, $date,$do_no, $so_no,$companynm,$factory_name,$so_status, $m_name, $hsn, $qty, $uom, $total_issue, $qty_balance, $qty_apprv];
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
