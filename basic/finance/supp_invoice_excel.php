<?php 
require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);
$empid = $_SESSION['ERP_SESS_ID'];

$vendqry=$db->getRecordsfromDatabase("x.id,x.inv_no,z.`supplier_name`,a.`invc_dte`,a.`dispatch_date`,x.status,x.is_cancel","`prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_po_order` b","x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`inv_no` = a.`inv_no` AND a.`ref_unq_id`= b.`unique_id` AND x.`is_supplier_assign`='0' GROUP BY x.`id` UNION SELECT v.id, t.challan_no, u.supplier_name, t.challan_dt, t.dispatch_dt, t.status, '0' AS is_cancel FROM `fin_inv_proc_supplier` t, `prj_supplier` u, `prj_mrn` v WHERE t.`suplr_id` = u.`id` AND v.inv_no=t.challan_no","","");
$invcnt=$vendqry->num_rows;
if($invcnt>0){
    $delimiter = ","; 
    $filename = "supp_inv_" .time(). ".csv";
    // Create a file pointer 
    $f = fopen('php://memory', 'w'); 
    // Set column headers 
    $fields = array('SUPPLIER INVOICE LIST');
    fputcsv($f, $fields, $delimiter);
    $fields = array('S/N', 'Invoice No.', 'Invoice Date', 'Supplier', 'PO No.', 'Status'); 
    fputcsv($f, $fields, $delimiter);     
    // Output each row of the data, format line as csv and write to file pointer 
    $cnt = 1;
	while($fet=$vendqry->fetch_object()){
        $idm = $fet->id;
		$supplier_name = $fet->supplier_name;
		$challan_no = $fet->inv_no;
		$challan_dt = $fet->invc_dte;
		$dispatch_dt = $fet->dispatch_date;
		$is_cancel = $fet->is_cancel;
		$status = $fet->status;
		//$unique_id = $fet->unique_id;
		//$mrn_dte = $fet->mrn_dte;
		if($is_cancel==1){
			$invno=$challan_no;
			$stname="Cancelled";
			$ststyle="style='color:red';";
		}else if($status==1){
			$stname="Invoice Processed";
			$ststyle="style='color:orange';";
		}else if($status==2){
			$stname="Commercial Passed";
			$ststyle="style='color:lawngreen';";
		}else if($status==3){
			$stname="Finance Processed";
			$ststyle="style='color:green';";
		}

		//$pono=$db->shownamefromidAlt("x.po_no","prj_po_order x,prj_mrn y,prj_dispatch z","y.inv_no=z.inv_no AND z.ref_unq_id = x.unique_id AND y.id='$idm'");
		$results = mysqli_query($con,"SELECT x.po_no FROM prj_po_order x,prj_mrn y,prj_dispatch z WHERE y.inv_no=z.inv_no AND z.ref_unq_id = x.unique_id AND y.id='$idm'") or die(mysqli_error($con)) ; 
		while($fet=mysqli_fetch_object($results))
		{
		$pos_no = $fet->po_no;
		}

        $lineData = array($cnt, $challan_no, $challan_dt, $supplier_name, $pos_no, $stname); 
        fputcsv($f, $lineData, $delimiter);
        $cnt++; 
    }
}else{
	$lineData = array("", "", "", "! No Record Found !", "", "", ""); 
	fputcsv($f, $lineData, $delimiter);
} 
     
// Move back to beginning of file 
fseek($f, 0); 
 
// Set headers to download file rather than displayed 
header('Content-Type: text/csv'); 
header('Content-Disposition: attachment; filename="' . $filename . '";'); 
 
//output all remaining data on a file pointer 
fpassthru($f);
exit; 
?>