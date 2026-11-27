<?php 
require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);
$empid = $_SESSION['ERP_SESS_ID'];

$vendqry=$db->getRecordsfromDatabase("*","fin_voucher","","","");
$invcnt=$vendqry->num_rows;
if($invcnt>0){
    $delimiter = ","; 
    $filename = "vender_inv_" .time(). ".csv";
    // Create a file pointer 
    $f = fopen('php://memory', 'w'); 
    // Set column headers 
    $fields = array('VENDOR INVOICE LIST');
    fputcsv($f, $fields, $delimiter); 
    $fields = array('S/N', 'Invoice No.', 'Invoice Date', 'Vendor', 'Project', 'Job Order', 'Status'); 
    fputcsv($f, $fields, $delimiter);     
    // Output each row of the data, format line as csv and write to file pointer 
    $cnt = 1;
	while($fetchp=$vendqry->fetch_object()){
        $cdt = $fetchp->cdt;
		$userdt = $fetchp->userdt;
		$invno = $fetchp->invno;
		$cinvno = $fetchp->cinvno;
		$is_cancel = $fetchp->is_cancel;
		$vendornm = $fetchp->vendornm;
		$projnm = $fetchp->projnm;
		$joborder = $fetchp->joborder;
		$status = $fetchp->chkstat;
		$uniqid = $fetchp->uniqid;

		if($is_cancel==1){
			$invno=$cinvno;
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
		}else if($status==4){
			$stname="Re Check Request";
			$ststyle="style='color:red';";									    			
		}

		$cdt = date('d-m-Y',strtotime($cdt));
		$userdt = date('d-m-Y',strtotime($userdt));
		$projnm=$db->shownamefromidAlt("pname","prj_project","id=$projnm");
		$vendor=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$vendornm");
		$jon=$db->shownamefromidAlt("jon","prj_joborder_req","id=$joborder");

        $lineData = array($cnt, $invno, $userdt, $vendor, $projnm, $jon, $stname); 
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