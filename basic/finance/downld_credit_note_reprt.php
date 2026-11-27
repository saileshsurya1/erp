<?php 
 //error_reporting(0);
 require_once('../auth.php');
 require_once('../config.php');
 include_once("../mpdf/mpdf/vendor/autoload.php");
 //require_once("../tender/mpdf/mpdf.php");
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
 ?>
<?php


$mpdf = new \Mpdf\Mpdf([
    'mode' => 'c',
    'format' => 'A4',
    'default_font_size' => 15,
    'default_font' => 'Arial',
    'margin_left' => 15,
    'margin_right' => 15,
    'margin_top' => 16,
    'margin_bottom' => 16,
    'margin_header' => 9,
    'margin_footer' => 9,
    'orientation' => 'P'
]);
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Credit Note List Report
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();       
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
				$companyname=$db->shownamefromidAlt("companynm","fin_customers","id=$srch_cust");
				$organisation2=$db->shownamefromidAlt("organisation","prj_organisation","id=$srch_org_id");
        ?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['srch_org_id'])&&isset($_GET['srch_cust'])&&isset($_GET['fromdt'])&&isset($_GET['todt'])&&$_GET['fromdt']!=""&&$_GET['todt']!=""&&$_GET['srch_org_id']!=""&&$_GET['srch_cust']!="")
         {
            echo "Displaying Data Of Organization: ($organisation2) Customer : ($companyname)  From Date :($fromdt) To :($todt)";
         }
		 if(isset($_GET['srch_cust'])&&isset($_GET['fromdt'])&&isset($_GET['todt'])&&$_GET['fromdt']!=""&&$_GET['todt']!=""&&$_GET['srch_cust']!=""&&$_GET['srch_org_id']=="")
         {
            echo "Displaying Data Of Customer : ($companyname)  From Date :($fromdt) To :($todt)";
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
            echo "Displaying Data Customer : ($companyname)";
         } 
        else if(isset($_GET['srch_org_id'])&&isset($_GET['srch_cust'])&&$_GET['fromdt']==""&&$_GET['todt']=="" ) 
		{echo "Displaying Data Organization : ($organisation2) Customer : ($companyname)";} 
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
								<th>Customer/Company</th>
								<th>Status</th>
							</tr>
						</thead>

				<tbody>
	                <?php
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
						//$credcnt=0;//static

						if($credcnt>0){
							$slno=0;
							while($creditrec=$creditqry->fetch_assoc()){
								$slno++;
								$id=$creditrec['id'];
								$dispatch_id=$creditrec['dispatch_id'];
								$cust_id=$creditrec['cust_id'];
								$creditnote_no=$creditrec['creditnote_no'];
								if($creditnote_no=="")$cnno="XXXXXXXXXXXX";
								else $cnno=$creditnote_no;
								$to_org_id=$creditrec['to_org_id'];
								$head_id=$creditrec['head_id'];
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

								$invoice_no=$db->shownamefromidAlt("invoice_no","crmwtp_dispatch_details","id=$dispatch_id");
								$companynm=$db->shownamefromidAlt("companynm","fin_customers","id=$cust_id");
								$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
								//$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");
								$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
								?>
								<tr>
									<td align="center"><?=$slno?></td>
									<td><?=$cnno?></td>
									<td><?=$invoice_no?></td>
									<td><?=$format_return_date?></td>
									<td align="right"><?=$total_amt?></td>
									<td><?=$organisation?></td>
									<td><?=$subtypenm?></td>
									<td><?=$companynm?></td>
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


$mpdf->Output("Credit_Note_report_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>