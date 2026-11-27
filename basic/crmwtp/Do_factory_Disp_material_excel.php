<?php
// File name for the CSV
$filename = "Factory_DO_DISP_material.csv";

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
$lineData = array("SL.NO","Company Name","Company Address","PI No","PI Date","Mode","Transporter GSTIN","Contact No","Email","PO Date","DO Date","Challan Date","Challan No","Invoice No","Invoice Date","DATE","CHALAN NO","CHALAN AMOUNT","DO NO", "CREATED BY","CUSTOMER", "SO NO","AMOUNT","TRANSPORTER","LR NO","VEHICLE","DRIVER","DRIVER NO","STATUS", "MATERIAL", "HSN", "QUANTITY", "UOM", "RATE","BASIC","GST","IGST", "CGST", "SGST", "GST Amount", "TOTAL Amount","Billing Customer Name","Billing Country","Billing Address","Billing City","Billing State","Billing Zip Code","Billing Phone","Billing Fax","Billing Contact Person","Billing GSTIN","Billing Cell","Shipping Customer Name","Shipping Country","Shipping Address","Shipping City","Shipping State","Shipping Zip Code","Shipping Phone","Shipping Fax","Shipping Contact Person","Shipping GSTIN","Shipping Cell");
fputcsv($file, $lineData);

// Check if so_type is set
if (isset($_POST['factory_DO_DISP_material'])) {

    $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,p.`po_amount`,s.`so_no` as do_no  FROM `crmwtp_dispatch_details` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p ,crmwtp_solist s WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer` AND x.`status`='1' and x.`so_no`=p.`ref_id`  AND s.`id`=x.`do_id` ORDER BY x.`id` DESC");
    $i = 1;
    while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
      $id=$fetch->id;
      $result12 = mysqli_query($con,"SELECT x.*,d.*,z.`fullname`,z.`contact`,z.`uemail`,c.`companynm`,c.`prmcontnm`,l.`so_no` as do_no,l.`so_date` as do_date,f.`factory_incharge` FROM `crmwtp_po_details` x,`mstr_emp` z,fin_customers c, crmwtp_dispatch_details d,crmwtp_solist l, crmwtp_factory f WHERE  x.`created_by`=z.`id` AND x.`status`='1'  AND c.`id`=x.`customer` AND  x.`ref_id`=d.`so_no` AND l.`po_no`=x.`po_no` AND f.`id`=l.`factory` AND d.`id`=".$id." GROUP BY d.id ORDER BY x.`id` DESC");
      $row1=mysqli_fetch_object($result12);
      $sql_fetch = mysqli_query($con,"SELECT x.*, y.fullname, z.sname,a.typenm,b.subtypenm FROM `fin_customers` x, `mstr_emp` y, `prj_state` z,fin_grouping_type a, fin_grouping_subtype b WHERE x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` AND x.`status`='1' AND x.`group_type`=a.`id` AND x.`group_subtype`=b.`id` AND x.`id`=".$row1->customer);                    
      $fetch1 = mysqli_fetch_object($sql_fetch);


        $splyqr = mysqli_query($con, "SELECT sname FROM `prj_state` WHERE `id`='$fetch1->bilstate'");
        $fthst = mysqli_fetch_object($splyqr);
        $splyqr1 = mysqli_query($con, "SELECT sname FROM `prj_state` WHERE `id`='$row1->shipping_state'");
        $fthst1 = mysqli_fetch_object($splyqr);

        $splyqr = mysqli_query($con,"SELECT organisation FROM `prj_organisation` WHERE `id`='$row1->organisation'");
          $fthst1 = mysqli_fetch_object($splyqr);
        $splyqr = mysqli_query($con,"SELECT * FROM `pur_address` WHERE `id`='$row1->company_address'");
          $fthst2 = mysqli_fetch_object($splyqr);

        $slno = $i;
        $date = $fetch->date;
        $challan_no = $fetch->challan_no;
        $challan_amount = $fetch->challan_amount;
        $do_no = $fetch->do_no;
        $fullname = $fetch->fullname;
        $companynm = $fetch->companynm;
        $ref_id = $fetch->ref_id;
        $po_amount = $fetch->po_amount;
        $transporter = $fetch->transporter;
        $lr_no = $fetch->lr_no;
        $vehicle_no = $fetch->vehicle_no;
        $driver_name = $fetch->driver_name;
        $driver_contno = $fetch->driver_contno;
        $status = $fetch->dispatch_status;
        if($status=='0')
          {
            $stat ='Raised';
          } 
          else if($status=='2')
          {
            $stat ='Rejected';
          }
          else if($status=='1')
          {
            $stat ='Finance Approved';
          }
          else if($status=='3')
          {
            $stat ='Invoiced';
          }

          $id = $fetch->id;

          $total_igst = 0;
          $total_cgst = 0;
          $total_sgst = 0;
          $total_gst = 0;
          $total_amt = 0;
          $total_basic = 0;



            $bil_cus = $fetch1->companynm;
            $bil_cou = $fetch1->bilcntry;
            $bil_add = $fetch1->biladd;
            $bil_city = $fetch1->bilcity;
            $bil_state = $fthst->sname;
            $bil_zip = $fetch1->bilzip;
            $bil_ph = $fetch1->bilphone;
            $bil_fx = $fetch1->bilfax;
            $bil_cont = $fetch1->prmcontnm;
            $bil_gst = $fetch1->gstin;
            $bil_mob = $fetch1->mobileno;

            $ship_cus = $fetch1->companynm;
            $ship_cou = $row1->shipping_country;
            $ship_add = $row1->shipping_address;
            $ship_city = $row1->shipping_city;
            $ship_state =$fthst1->sname;
            $ship_zip = $row1->shipping_pin; 
            $ship_ph = $row1->shipping_phone;
            $ship_fx = $row1->shipping_fax;
            $ship_cont = $row1->shipping_contperson;
            $ship_gst = $fetch1->gstin;
            $ship_mob = $fetch1->mobileno;


$Company_Name =$fthst1->organisation;
$Company_Address =$fthst2->addrs_1.' ,'.$fthst2->addrs_2.' ,'.$fthst2->addrs_2;
$PI_No =$row1->pi_no;
$PI_Date =$row1->pi_date;
$Mode =$row1->mode;
$Transporter_GSTIN =$row1->gstin_no;
$Contact_No =$row1->contact; 
$Email =$row1->uemail;
$PO_Date =$row1->po_date;
$DO_Date =$row1->do_date;
$Challan_Date =$row1->challan_date;
$Challan_No =$row1->challan_no;
$Invoice_No =$row1->invoice_no;
$Invoice_Date =$row1->invoice_date;

          $result2 = mysqli_query($con,"SELECT x.*,y.* FROM `crmwtp_po_items` x,crmwtp_dispatch_items y ,crmwtp_po_details z WHERE  z.`id`=x.`po_id` AND  z.`ref_id`=y.`so_no`  AND  y.`material_id`=x.`material_id` AND y.`dispatch_id`='$id' ORDER BY x.`id` ASC");

          while ($row2 = mysqli_fetch_object($result2)) {

            $id_m=$row2->material_id;
            $query1 = mysqli_query($con, "SELECT model_name FROM crmwtp_product_details WHERE id = '$id_m' ORDER BY id DESC LIMIT 1");
            $row = mysqli_fetch_object($query1);
            $m_name=$row->model_name;

            if ($row2->material_type == 2) {
              $material=$row2->material_id;
            } else {
              $material=$m_name;
            }

             $amount=$row2->dispatch_qty*$row2->rate;
             $igst=($amount*$row2->igst)/100;
             $cgst=($amount*$row2->cgst)/100;
             $sgst=($amount*$row2->sgst)/100;
             $tot_gst=$igst+$cgst+$sgst;
             $tot_amount=$amount+$tot_gst;

            $slno = $i++;

            $hsn = $row2->hsn;
            $qty = $row2->dispatch_qty;
            $uom = $row2->uom;
            $rate = $row2->rate;
            $bastic_total=$row2->rate*$row2->dispatch_qty;
            $gst=($row2->igst)?$row2->igst:$row2->cgst*2;

              
            $lineData = [$slno, $Company_Name, $Company_Address, $PI_No, $PI_Date, $Mode, $Transporter_GSTIN, $Contact_No, $Email, $PO_Date, $DO_Date, $Challan_Date, $Challan_No, $Invoice_No, $Invoice_Date, $date, $challan_no, $challan_amount, $do_no, $fullname, $companynm, $ref_id, $po_amount, $transporter, $lr_no, $vehicle_no, $driver_name, $driver_contno, $stat, $material, $hsn, $qty, $uom, $rate, $bastic_total, $gst, $igst, $cgst, $sgst, $tot_gst, $tot_amount, $bil_cus, $bil_cou, $bil_add, $bil_city, $bil_state, $bil_zip, $bil_ph, $bil_fx, $bil_cont, $bil_gst, $bil_mob, $ship_cus, $ship_cou, $ship_add, $ship_city, $ship_state, $ship_zip, $ship_ph, $ship_fx, $ship_cont, $ship_gst, $ship_mob];

              fputcsv($file, $lineData);
          }



        $result2 = mysqli_query($con,"SELECT y.*,z.subtypenm FROM crmwtp_dispatch_otheritems y ,fin_grouping_subtype z WHERE    y.`material_id`=z.`id` AND y.`dispatch_id`='$id' ORDER BY y.`id` ASC ");

          while ($row2 = mysqli_fetch_object($result2)) {

             $amount=$row2->qty*$row2->rate;
             $igst=($amount*$row2->igst)/100;
             $cgst=($amount*$row2->cgst)/100;
             $sgst=($amount*$row2->sgst)/100;
             $tot_gst=$igst+$cgst+$sgst;
             $tot_amount=$amount+$tot_gst;

            $slno = $i++;
            $material=$row2->subtypenm;
            $hsn = $row2->hsn;
            $qty = $row2->qty;
            $uom = $row2->uom;
            $rate = $row2->rate;
            $bastic_total=$row2->amount;
            $gst=($row2->igst)?$row2->igst:$row2->cgst*2;
              
            $lineData = [$slno, $Company_Name, $Company_Address, $PI_No, $PI_Date, $Mode, $Transporter_GSTIN, $Contact_No, $Email, $PO_Date, $DO_Date, $Challan_Date, $Challan_No, $Invoice_No, $Invoice_Date, $date, $challan_no, $challan_amount, $do_no, $fullname, $companynm, $ref_id, $po_amount, $transporter, $lr_no, $vehicle_no, $driver_name, $driver_contno, $stat, $material, $hsn, $qty, $uom, $rate, $bastic_total, $gst, $igst, $cgst, $sgst, $tot_gst, $tot_amount, $bil_cus, $bil_cou, $bil_add, $bil_city, $bil_state, $bil_zip, $bil_ph, $bil_fx, $bil_cont, $bil_gst, $bil_mob, $ship_cus, $ship_cou, $ship_add, $ship_city, $ship_state, $ship_zip, $ship_ph, $ship_fx, $ship_cont, $ship_gst, $ship_mob];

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
