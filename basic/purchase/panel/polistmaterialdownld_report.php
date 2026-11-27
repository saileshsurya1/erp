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
    $lineData = array("PO No","PR Type","PO Date","Material","UOM","Item Rate","Item GST Rate","Project","Sub Project","Supplier Name","Status");
    fputcsv($file,$lineData);

$enqryqry = mysqli_query($con,"SELECT y.*,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,u.`spname`,b.`supplier_name`,d.`sname` FROM `prj_po_order` y, `prj_project` z,  `prj_supplier` b,`mstr_status` d,`prj_subproject` u WHERE y.`prj_id` = z.`id` AND y.`sp_id` = u.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` ORDER BY y.`id` DESC");



while($fetchp = mysqli_fetch_object($enqryqry)){                             
                         
$apprv_date = $fetchp->apprv_date;
$po_no = $fetchp->po_no;

 $total_sum_all = "Rs. ".round($fetchp->total_sum_all);
                        $pname = $fetchp->pname;
                        $spname = $fetchp->spname;
          $uniqueId  = $fetchp->unique_id;             
   $supplier_name = $fetchp->supplier_name;
                           
        $status = $fetchp->sname;
                          
                     
                     //$po_qry_in = mysqli_query($con, "SELECT DISTINCT (x.`po_no`) FROM `prj_dispatch_initial_po_material` x, `prj_dispatch` y WHERE x.`unique_id` = y.`unique_id`  AND x.`po_no`='".$po_no."' AND y.`status`='1'");

        $po_qry_in = mysqli_query($con, "SELECT DISTINCT (x.`pr_no`) FROM `prj_quote_material_vitual_table` x, `prj_po_order` y WHERE x.`unique_id` = y.`unique_id`  AND x.`unique_id`='".$uniqueId."' AND y.`status`='1'");

$ft_po = mysqli_fetch_object($po_qry_in);
$pr_no = $ft_po->pr_no;

 if(mysqli_num_rows($po_qry_in) > 0){

    $po_qry = mysqli_query($con, "SELECT x.`material_id`,y.`uom`,y.`material_name` FROM `prj_quote_material_vitual_table` x, `prj_material` y,`prj_po_order` z WHERE x.`material_id`=y.`id` AND z.`status`='1' AND x.`unique_id`= z.`unique_id` AND x.`unique_id`= '".$uniqueId."' AND x.`pr_no`='".$pr_no."' GROUP BY x.`material_id`"); 
                     
                      //$po_qry = mysqli_query($con, "SELECT x.`modl_id`,x.`uom`,sum(x.`dispatched_qty`) as k,x.`ordr_qty`as l,x.`pending`,y.`material_name` FROM `prj_dispatch_initial_po_material` x, `prj_material` y,`prj_dispatch` z WHERE x.`modl_id`=y.`id` AND z.`status`='1' AND x.`unique_id`= z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`po_no`='".$po_no."' GROUP BY x.`modl_id`"); 
                    while($roww = mysqli_fetch_object($po_qry)) {
                        $material_name = $roww->material_name;
                        $uom = $roww->uom;
          //$oder_qty = $roww->l;
          //$dispatch_qty = $roww->k;
          //$pend_qty = $roww->l - $roww->k;
$modl_id = $roww->material_id;
                        $amnt_qry = mysqli_query($con, "SELECT `rate` as amount, `gst_rate` as gst_amount FROM `prj_quotation_material` WHERE `matid`='".$modl_id."' AND `unique_id`= '".$uniqueId."'");
$rown = mysqli_fetch_object($amnt_qry);
          
          $amount = $rown->amount;
          
$gst_amount = $rown->gst_amount;
	
$lineData = array($po_no,$pr_no,$apprv_date,$material_name,$uom,$amount,$gst_amount,$pname,$spname,$supplier_name,$status );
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