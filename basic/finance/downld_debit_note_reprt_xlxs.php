<?php 
 //error_reporting(0);
 require_once('../auth.php');
 require_once('../config.php');
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
 ?>
 
<?php
$filename="Debit_Note_report".date("Y-m-d").".csv";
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
	$orgstmt="AND org_id=$srch_org_id";
}else $orgstmt="";

if(isset($_GET['srch_head']) && $_GET['srch_head']!=''){
	$srch_head=$_GET['srch_head'];
	$headstmt="AND user_type=$srch_head";
	if($srch_head==1){
		$usertypename="Supplier";
		$usersres=$db->getRecordsfromDatabase("id,supplier_name AS username","prj_supplier","id IN(SELECT user_id FROM debit_notes WHERE id>0 $dtstmt $orgstmt $headstmt $stsstmt GROUP BY user_id)","supplier_name ASC","");
	}else if($srch_head==2){
		$usertypename="Vendor";
		$usersres=$db->getRecordsfromDatabase("id,vendor_name AS username","prj_vendor","id IN(SELECT user_id FROM debit_notes WHERE id>0 $dtstmt $orgstmt $headstmt $stsstmt GROUP BY user_id)","vendor_name ASC","");
	}else if($srch_head==3){
		$usertypename="Tansporter";
		$usersres=$db->getRecordsfromDatabase("id,transport_name AS username","prj_transport","id IN(SELECT user_id FROM debit_notes WHERE id>0 $dtstmt $orgstmt $headstmt $stsstmt GROUP BY user_id)","transport_name ASC","");
	}
}else{
	$headstmt="";
	$usertypename="User Name";
	$usersres=$db->getRecordsfromDatabase("id,transport_name AS username","prj_transport","id IN(SELECT user_id FROM debit_notes WHERE id>0 $dtstmt $orgstmt $headstmt $stsstmt GROUP BY user_id)","transport_name ASC","");
}
if(isset($_GET['srch_cust']) && $_GET['srch_cust']!=''){
	$srch_cust=$_GET['srch_cust'];
	$custstmt="AND user_id=$srch_cust";
}else $custstmt="";

if(isset($_GET['srch_status']) && $_GET['srch_status']!=''){
	$srch_status=$_GET['srch_status'];
	$stsstmt="AND status=$srch_status";
}else $stsstmt="";

$creditqry=$db->getRecordsfromDatabase("*","debit_notes","id>0 $dtstmt $orgstmt $headstmt $custstmt $stsstmt","updated DESC","");
//echo"<pre>"; print_r($result); exit;
//  while($row = mysqli_fetch_array($creditqry))
// {
//    print_r($row);exit;
// } 

$orgres=$db->getRecordsfromDatabase("id,organisation","prj_organisation","id>0","","");

    
$lineData = array("#","Debit Note No.","Invoice No.","Return Date","Amount",$usertypename,"Head","Company","Status");


fputcsv($file,$lineData);
 
	$i=1;      
	while($fetch=mysqli_fetch_object($creditqry))
	{    
		//print_r($fetch);exit;
				$id=$fetch->id;
				$inv_id=$fetch->inv_id;
				$return_date=$fetch->return_date;
				$total_amt=$fetch->total_amt;
				$user_type=$fetch->user_type;
				$user_id=$fetch->user_id;
				$format_return_date=date("d M Y",strtotime($return_date));
				//echo $format_return_date;exit;
				$debit_note_no=$fetch->debit_note_no;
				//echo $debit_note_no;exit;
				if($debit_note_no==""){
					$cnno="XXXXXXXXXXXX";
				}
				else{
					$cnno=$debit_note_no;
				} 
				$dispatch_id=$fetch->dispatch_id;
				$creditnote_no=$fetch->creditnote_no;
				$cust_id=$fetch->cust_id;
				if($creditnote_no==""){
					$cnno="XXXXXXXXXXXX";
				}
				else{ 
					$cnno=$creditnote_no;
					}
				if($user_type==1){
					$usertype_name="Supplier";
					$invoice_no=$db->shownamefromidAlt("challan_no","fin_inv_proc_supplier","id=$inv_id");
					$user_name=$db->shownamefromidAlt("supplier_name","prj_supplier","id=$user_id");
					$user_name=ucwords(strtolower($user_name));
				}else if($user_type==2){
					$usertype_name="Vendor";
					$invoice_no=$db->shownamefromidAlt("invno","fin_voucher","id=$inv_id");
					$user_name=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$user_id");
					$user_name=ucwords(strtolower($user_name));
				}else if($user_type==3){
					$usertype_name="Transporter";
					$invoice_no=$db->shownamefromidAlt("invno","transport_entry","id=$inv_id");
					$user_name=$db->shownamefromidAlt("transport_name","prj_transport","id=$user_id");
					$user_name=ucwords(strtolower($user_name));
				}
				//echo $user_name;exit;
				$a = $cnno;
				$b= $invoice_no;
				$c=$format_return_date;
				$d=$total_amt;
                $to_org_id=$fetch->org_id;
                $head_id=$fetch->head_id;
                $return_date=$fetch->return_date;
				$format_return_date=date("d M Y",strtotime($return_date));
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
				$e=$organisation;
				$f=$usertype_name;
				$g=$user_name;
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

	$sqlqwerty=mysqli_query($con,"SELECT prj_organisation.organisation  FROM `credit_notes`
	LEFT JOIN  prj_organisation ON credit_notes.to_org_id = prj_organisation.id
	WHERE credit_notes.id > '0' ORDER BY credit_notes.id desc");
	$fetchqwerty=mysqli_fetch_object($sqlqwerty);
	
	//echo"<pre>"; print_r($fetchqwerty); exit;
	$query1=$db->getRecordsfromDatabase("*","debit_notes","id>0 $dtstmt $orgstmt $headstmt $custstmt $stsstmt","updated DESC","");
	$query2=mysqli_fetch_object($query1);
	$usertype=$query2->user_type;
	$userid=$query2->user_id;
	$toorgid=$query2->org_id;
	//echo $user_type;exit;
	if($usertype==1){
		$usertname="Supplier";
		$uname2=$db->shownamefromidAlt("supplier_name","prj_supplier","id=$userid");
		$uname=ucwords(strtolower($uname2));
	}else if($usertype==2){
		$usertname="Vendor";
		$uname2=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$userid");
		$uname=ucwords(strtolower($uname2));
	}else if($usertype==3){
		$usertname="Transporter";
		$uname2=$db->shownamefromidAlt("transport_name","prj_transport","id=$userid");
		$uname=ucwords(strtolower($uname2));
	}else{
		$usertname="User Name";
		$uname="User Name";
	}
	$orgid=$_GET['srch_org_id'];
	$organisation2=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgid");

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
	{
		echo "Displaying Data Organization : ($organisation2) $usertname : ($uname)";
	} 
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

