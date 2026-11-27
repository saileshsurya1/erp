<?php
$filename = 'invoice_dwnld.csv';
 header("Content-Description: File Transfer");
 header("Content-Disposition: attachment; filename=" . $filename);
 header("Content-Type: application/csv");
 header("Content-Type: text/html");
    require_once('../../auth.php');
    require_once('../../config.php');
function amountCalcultion($con, $unique_id, $invNo){



    $total_amount = 0;



    $qrt12 = mysqli_query($con,"SELECT y.`dispatched_qty` as dsq, y.`modl_id` as matId, y.`po_no` FROM `prj_dispatch_initial_po_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  a.`unique_id` = '$unique_id' AND y.`ref_inv_no` = '$invNo'");



    while($ftc12 = mysqli_fetch_object($qrt12)){



    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$ftc12->matId' AND z.`po_no` = '$ftc12->po_no' AND y.`status`='1'");

    $fetchmat = mysqli_fetch_object($ftch_mat);



     $amount = (int)$ftc12->dsq*(int)$fetchmat->rate;

     $gst_amount = ((int)$ftc12->dsq*(int)$fetchmat->rate*(int)$fetchmat->gst_rate)/100;

     $total_amount = $total_amount + ($amount+$gst_amount);

 }

     return round($total_amount);



}
    function convertDateFormat($inputDate) {        
        $dateArray = explode('/', $inputDate);
        
        
        
        $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
        return $result;
      }

    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No","Invoice No.","Invoice Date", "Total Amount", "PO No", "Supplier Name","Organisation", "Godown");
    fputcsv($file, $column_headers);
    $query = "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`invc_dte`, c.`organisation`, a.`unique_id` as unqId FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `prj_dispatch` a, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`inv_no`= x.`inv_no` AND a.`suplr_name_id`= x.`suplr_name_id` AND a.`ordr_dte`= x.`ordr_dt` AND a.`org_name_id` = c.`id` AND x.`status`='1' AND a.`status`='1'";
                if($_POST['fdate']){
    $fdt = convertDateFormat($_POST['fdate']);
}if($_POST['edate']){
                $tdt = convertDateFormat($_POST['edate']);
            }
                $inv_no = $_POST['inv_no'];
                $po_no = $_POST['po_no'];
     
      $supplier_name = $_POST['supplier_name'];
      $organisation = $_POST['organisation'];
     
      $godwn_id = $_POST['godown_name'];

      $altbsurch = $_POST['search_input_all'];
      if ($po_no != '') {  
         $query = "SELECT DISTINCT(x.`inv_no`), x.*, y.`inventory_name`, z.`supplier_name`, a.`invc_dte`, c.`organisation`, a.`unique_id` as unqId FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `prj_dispatch` a, `prj_organisation` c, `prj_dispatch_initial_po_material` b, `prj_po_order` d WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`inv_no`= x.`inv_no` AND a.`suplr_name_id`= x.`suplr_name_id` AND a.`ordr_dte`= x.`ordr_dt` AND a.`org_name_id` = c.`id` AND x.`status`='1' AND a.`status`='1' AND b.`ref_inv_no`= x.`inv_no` AND a.`inv_no`= x.`inv_no` AND b.`unique_id`= a.`unique_id` AND b.`po_no` = d.`po_no` AND b.`dispatched_qty` > 0 AND d.`po_no` LIKE '%$po_no%'";
      }        
                
      if ($inv_no != '') {
         $query .= " AND x.`inv_no` LIKE '%$inv_no%'";
      }
      if ($supplier_name != '') {
         $query .= " AND x.`suplr_name_id` = '$supplier_name'";
      }
      
      if ($godwn_id != '') {
         $query .= " AND x.`godwn_id` = '$godwn_id'";
      }
      
      if ($organisation != '') {
         $query .= " AND a.`org_name_id` = '$organisation'";
      }

      
     
            if(isset($fdt) && isset($tdt)){
            $query .= " AND date(a.`invc_dte`) BETWEEN '$fdt' AND '$tdt'";
            } else if(isset($fdt)){
            $query .= " AND date(a.`invc_dte`) = '$fdt'";
            } else if(isset($tdt)){
            $query .= " AND date(a.`invc_dte`) = '$tdt'";
            }

            if($altbsurch !=""){
         $query .= " AND ( DATE_FORMAT(a.`invc_dte`, '%d/%m/%Y') LIKE '%$altbsurch%' OR  x.`inv_no` LIKE '%$altbsurch%' OR z.`supplier_name` LIKE '%$altbsurch%' OR y.`inventory_name` LIKE '%$altbsurch%' OR c.`organisation` LIKE '%$altbsurch%')";
        }
    $query .= "ORDER BY x.`id` DESC";            
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
    $Error_message = "NO RECORDS FOUND.";
    }else{       
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $po_array = array(); 

                            $results1 = mysqli_query($con,"SELECT DISTINCT(`po_no`) FROM `prj_dispatch_initial_po_material` WHERE `ref_inv_no`= '$fetch->inv_no' AND `unique_id`= '$fetch->unqId' AND `dispatched_qty` > 0"); 

                            while($fet1=mysqli_fetch_object($results1)){



                                $po_details = mysqli_query($con,"SELECT `id` FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$fet1->po_no'");

                           

                                $pr_ftch= mysqli_fetch_object($po_details);



                                $poIds = $fet1->po_no;

                                $po_array[] = trim($poIds);

                            }

                            $po_string=implode(",", $po_array);

                            $po_string=trim($po_string);  
    $data = array(
    $i,
    $fetch->inv_no,
    date('d/m/Y', strtotime($fetch->invc_dte)),
    amountCalcultion($con, $fetch->unique_id, $fetch->inv_no),
    $po_string,
    $fetch->supplier_name,
    $fetch->organisation, 
    $fetch->inventory_name,
    
               
   
    );
        fputcsv($file, $data);  
        $i++;
    }
}
    fclose($file);
    readfile($filename);
    unlink($filename);
    exit();
?>
