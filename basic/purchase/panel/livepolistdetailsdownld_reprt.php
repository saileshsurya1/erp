<?php
//error_reporting(0);
 require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php   
     
$filename = "polistdetails_report_sheet.csv";

$file = fopen($filename,"w");
    $gDate = "Generated on ".date('d/m/Y h:m:s');
    $lineData = array($gDate);
    fputcsv($file,$lineData);
    $lineData = array("PO No","PO Date","Material","UOM","Qty. Ordered","Dispatched","Pending","Item Rate","Project","Supplier Name","Status");
    fputcsv($file,$lineData);

$enqryqry = mysqli_query($con,"SELECT y.*,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,b.`supplier_name`,d.`sname` FROM `prj_po_order` y, `prj_project` z,  `prj_supplier` b,`mstr_status` d WHERE y.`prj_id` = z.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND y.`follow_up_status` IN (1,2,3,6,7) AND y.`status` = '1' ORDER BY y.`id` DESC");



while($fetchp = mysqli_fetch_object($enqryqry)){                             
                         
$apprv_date = $fetchp->apprv_date;
$po_no = $fetchp->po_no;

 $total_sum_all = "Rs. ".round($fetchp->total_sum_all);
                        $pname = $fetchp->pname;
     $uniqueId  = $fetchp->unique_id;                  
   $supplier_name = $fetchp->supplier_name;
                           
        $status = $fetchp->sname;
                          
                     
                     $po_qry_in = mysqli_query($con, "SELECT DISTINCT (x.`po_no`) FROM `prj_dispatch_initial_po_material` x, `prj_dispatch` y WHERE x.`unique_id` = y.`unique_id`  AND x.`po_no`='".$po_no."' AND y.`status`='1'");

$ft_po = mysqli_fetch_object($po_qry_in);


 if(mysqli_num_rows($po_qry_in) > 0){
                     
                      //$po_qry = mysqli_query($con, "SELECT x.`modl_id`,x.`uom`,sum(x.`dispatched_qty`) as k,x.`ordr_qty`as l,x.`pending`,y.`material_name` FROM `prj_dispatch_initial_po_material` x, `prj_material` y,`prj_dispatch` z, `prj_quotation_material` a WHERE x.`modl_id`=y.`id` AND z.`status`='1' AND a.`unique_id`= z.`unique_id` AND a.`matid` = x.`modl_id` AND x.`unique_id`= z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`po_no`='".$po_no."' GROUP BY x.`modl_id`"); 
    $po_qry = mysqli_query($con, "SELECT x.`modl_id`,x.`uom`,sum(x.`dispatched_qty`) as k,x.`ordr_qty`as l,x.`pending`,y.`material_name` FROM `prj_dispatch_initial_po_material` x, `prj_material` y,`prj_dispatch` z WHERE x.`modl_id`=y.`id` AND z.`status`='1' AND x.`unique_id`= z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`po_no`='".$po_no."' GROUP BY x.`modl_id`"); 
                    while($roww = mysqli_fetch_object($po_qry)) {

          $material_name = $roww->material_name;
          $uom = $roww->uom;
          $oder_qty = $roww->l;
          $dispatch_qty = $roww->k;
          $pend_qty = $roww->l - $roww->k;
$modl_id = $roww->modl_id;
	 $amnt_qry = mysqli_query($con, "SELECT `rate` as amount FROM `prj_quotation_material` WHERE `matid`='".$modl_id."' AND `unique_id`= '".$uniqueId."'");
$rown = mysqli_fetch_object($amnt_qry);
          
          $amount = $rown->amount;
$lineData = array($po_no,$apprv_date,$material_name,$uom,$oder_qty,$dispatch_qty,$pend_qty,$amount,$pname,$supplier_name,$status );
fputcsv($file,$lineData);
	}
}
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
unlink($filename);
exit();
										

?>