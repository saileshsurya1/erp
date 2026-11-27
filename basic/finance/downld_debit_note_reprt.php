<?php 
 //error_reporting(0);
 require_once('../auth.php');
 require_once('../config.php');
 require_once("../tender/mpdf/mpdf.php");
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
 ?>
<?php


 $mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Debit Note List Report
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();  
 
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
$credcnt=$creditqry->num_rows;

$orgres=$db->getRecordsfromDatabase("id,organisation","prj_organisation","id>0","","");
?>

<html lang="en">

    <head>

</head>
<!-- <body onload="window.print();"> -->
    <body>
    <div class="panel-body">
         <div class="table-responsive">
		 <?php   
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
				//echo $organisation2;exit;

        ?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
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
        ?></h4>
		 	 
	<?php   	

				$srch_org_id = $_GET['srch_org_id'];
				//echo $srch_org_id;exit;
				$srch_head = $_GET['srch_head']; 
				$srch_cust = $_GET['srch_cust']; 
				$srch_status = $_GET['srch_status']; 
                $todt = date("Y-m-d", strtotime($_GET['todt']));
				//echo $todt;exit;
                $fromdt = date("Y-m-d", strtotime($_GET['fromdt']));
				
	?>
         <table class="table table-striped table-bordered" id="tm_table">
						<thead>
							<tr class="success">
								<th>S/N</th>
								<th>Credit Note No</th>
								<th>Invoice No</th>
								<th>Return Date</th>
								<th>Amount</th>
								<th>Organisation</th>
								<th>Head</th>
								<th><?=$usertypename?></th>
								<th>Status</th>
							</tr>
						</thead>

				<tbody>
	                <?php
					
						//$credcnt=0;//static

						if($credcnt>0){
							$slno=0;
							while($creditrec=$creditqry->fetch_assoc()){
								$slno++;
								$id=$creditrec['id'];
								$inv_id=$creditrec['inv_id'];
								$user_type=$creditrec['user_type'];
								$user_id=$creditrec['user_id'];
								$debit_note_no=$creditrec['debit_note_no'];
								if($debit_note_no=="")$cnno="XXXXXXXXXXXX";
								else $cnno=$debit_note_no;
								$to_org_id=$creditrec['org_id'];
								$return_date=$creditrec['return_date'];
								$format_return_date=date("d M Y",strtotime($return_date));
								$status=$creditrec['status'];
								$total_amt=$creditrec['total_amt'];
								$status=$creditrec['status'];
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
								//number_format((float)$foo, 2, '.', '');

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
								
								$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
								//$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");
								//$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
								?>
								<tr>
									<td align="center"><?=$slno?></td>
									<td><?=$cnno?></td>
									<td><?=$invoice_no?></td>
									<td><?=$format_return_date?></td>
									<td align="right">&#8377;<?=$total_amt?></td>
									<td><?=$organisation?></td>
									<td><?=$usertype_name?></td>
									<td><?=$user_name?></td>
									<td><strong <?=$ststyle?>><?=$stname?></strong></td>
									
								</tr>
							<?php }
						}else{
							?>
							<tr>
								<td colspan="10" align="center">
									<strong style="color:red;">! No Record Found</strong>
								</td>
							</tr>
							<?php
						} ?>
					</tbody>
        </table>
     </div>
 </div>
 </body>

</html>
<?php
$content = ob_get_contents();
ob_end_clean();

//call watermark content aand image
$mpdf->SetWatermarkText('Surya International');
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;
$mpdf->WriteHTML($content);


$mpdf->Output("Debit_Note_report_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>