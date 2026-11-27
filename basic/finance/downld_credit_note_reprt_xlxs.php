<?php 
 //error_reporting(0);
 require_once('../auth.php');
 require_once('../config.php');
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
 ?>
 
<?php
$filename="Credit_Note_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";
$enteredid=$_SESSION['ERP_SESS_ID'];

$srch_org_id = $_GET['srch_org_id'];
//echo $srch_org_id;exit;
$srch_head = $_GET['srch_head']; 
$srch_cust = $_GET['srch_cust']; 
$srch_status = $_GET['srch_status']; 
$todt = date("Y-m-d", strtotime($_GET['todt']));
//echo $todt;exit;
$fromdt = date("Y-m-d", strtotime($_GET['fromdt']));

if(isset($_GET['fromdt']) && $_GET['fromdt']!='' && isset($_GET['todt']) && $_GET['todt']!=''){
	$fromdt=$_GET['fromdt'];
	$todt=$_GET['todt'];
}else{
	$fromdt=$edt_b41month;
	$todt=$edt;	
}
$dtstmt="AND return_date BETWEEN '$fromdt' AND '$todt'";
if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
	$srch_org_id=$_GET['srch_org_id'];
	$orgstmt="AND to_org_id=$srch_org_id";
}else $orgstmt="";

if(isset($_GET['srch_head']) && $_GET['srch_head']!=''){
	$srch_head=$_GET['srch_head'];
	$headstmt="AND head_id=$srch_head";
}else $headstmt="";

if(isset($_GET['srch_cust']) && $_GET['srch_cust']!=''){
	$srch_cust=$_GET['srch_cust'];
	$custstmt="AND cust_id=$srch_cust";
}else $custstmt="";

if(isset($_GET['srch_status']) && $_GET['srch_status']!=''){
	$srch_status=$_GET['srch_status'];
	$stsstmt="AND status=$srch_status";
}else $stsstmt="";
	
	$creditqry=$db->getRecordsfromDatabase("*","credit_notes","id>0 $dtstmt $orgstmt $headstmt $custstmt $stsstmt","updated DESC","");
	$credcnt=$creditqry->num_rows;
	
    
    $lineData = array("#","Credit Note No.","Invoice No.","Return Date","Amount","Organisation","Head","Company","Status");


fputcsv($file,$lineData);
 
	$i=1;      
	while($fetch=mysqli_fetch_object($creditqry))
	{    
				$id=$fetch->id;
				$dispatch_id=$fetch->dispatch_id;
				$creditnote_no=$fetch->creditnote_no;
				$cust_id=$fetch->cust_id;
				if($creditnote_no==""){
					$cnno="XXXXXXXXXXXX";
				}
				else{ 
					$cnno=$creditnote_no;
					}

				$a = $cnno;
                $to_org_id=$fetch->to_org_id;
                $head_id=$fetch->head_id;
                $return_date=$fetch->return_date;
				$total_amt=$fetch->total_amt;
				//echo $return_date;exit;
				$format_return_date=date("d M Y",strtotime($return_date));
				//echo $format_return_date;exit;
                $status=$fetch->status;
				if($status==1){
					$stname="Finally Approved";
					$ststyle="style='color:green';";
				}else if($status==-1){
					$stname="Pending";
					$ststyle="style='color:orange';";
				}else if($status==2){
					$stname="Initially Approved";
					$ststyle="style='color:lawngreen';";
				}else if($status==3){
					$stname="Cancelled";
					$ststyle="style='color:red';";									    			
				}
				$invoice_no=$db->shownamefromidAlt("invoice_no","crmwtp_dispatch_details","id=$dispatch_id");
				//echo $invoice_no;exit;
				$companynm=$db->shownamefromidAlt("companynm","fin_customers","id=$cust_id");
				$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
				//$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");
				$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
				$b=$invoice_no;
				$c=$format_return_date;
				$d=$total_amt;
				$e=$organisation;
				$f=$subtypenm;
				$g=$companynm;
				$h=$stname;
              	$lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h);
				  

	fputcsv($file,$lineData); 
	$i++; 
			}
    fclose($file);
	header("Content-Description: File Transfer");
	header("Content-Disposition: attachment; filename=".$filename);
	$srch_org_id = $_GET['srch_org_id'];
	$srch_head = $_GET['srch_head']; 
	$srch_cust = $_GET['srch_cust']; 
	$srch_status = $_GET['srch_status']; 
	$todt = date("Y-m-d", strtotime($_GET['todt']));
	$fromdt = date("Y-m-d", strtotime($_GET['fromdt']));
	$companyname=$db->shownamefromidAlt("companynm","fin_customers","id=$srch_cust");
	$organisation2=$db->shownamefromidAlt("organisation","prj_organisation","id=$srch_org_id");
	
	if(isset($_GET['srch_org_id'])&&isset($_GET['srch_cust'])&&isset($_GET['fromdt'])&&isset($_GET['todt'])&&$_GET['fromdt']!=""&&$_GET['todt']!=""&&$_GET['srch_org_id']!=""&&$_GET['srch_cust']!="")
	{
	echo "Displaying Data Of Organization: ($organisation2) $usertname : ($uname)  From Date :($fromdt) To :($todt)";
	}
	if(isset($_GET['srch_cust'])&&isset($_GET['fromdt'])&&isset($_GET['todt'])&&$_GET['fromdt']!=""&&$_GET['todt']!=""&&$_GET['srch_cust']!=""&&$_GET['srch_org_id']=="")
	{
	echo "Displaying Data Of $usertname : ($uname)  From Date :($fromdt) To :($todt)";
	}
	if(isset($_GET['srch_org_id'])&&isset($_GET['fromdt'])&&isset($_GET['todt'])&&$_GET['fromdt']!=""&&$_GET['todt']!=""&&$_GET['srch_org_id']!=""&&$_GET['srch_cust']=="")
	{
	echo "Displaying Data Of Organization: ($organisation2)  From Date :($fromdt) To :($todt)";
	}
	else if(isset($_GET['srch_org_id'])&&$_GET['fromdt']==""&&$_GET['todt']==""&&$_GET['srch_cust']=="")
	{
	echo "Displaying Data Organization : ($organisation2)";
	} 
	else if(isset($_GET['srch_cust'])&&$_GET['fromdt']==""&&$_GET['todt']==""&&$_GET['srch_org_id']=="" ) 
	{
	echo "Displaying Data $usertname : ($uname)";
	} 
else if(isset($_GET['srch_org_id'])&&isset($_GET['srch_cust'])&&$_GET['fromdt']==""&&$_GET['todt']=="" ) 
{echo "Displaying Data Organization : ($organisation2) $usertname : ($uname)";} 
else if(isset($_GET['fromdt']) && isset($_GET['todt']) && $_GET['srch_cust']==""&&$_GET['srch_org_id']=="") 
{
	echo "Displaying From Date : ($fromdt) To Date : ($todt) ";
}
	$contents = "$k \t \n";
	header("Content-Type: application/csv"); 
	header("Content-Type: text/html");
	echo $contents;
	readfile($filename); 
	unlink($filename);
    exit();
?>

