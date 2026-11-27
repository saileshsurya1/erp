<?php
ob_start();
require_once('../config.php'); 
require_once("mpdf/mpdf.php");
?>
<?php
	if(isset($_GET['view_id'])){
		$view_id = $_GET['view_id'];

		$mpdf = $mpdf = new mPDF('c',  // mode - default ''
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

// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}'); 

	}

	function AmountInWords($amount){
   $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
   // Check if there is any number after decimal
   $amt_hundred  = null;
   $count_length = strlen($num);
   $x = 0;
   $string = array();
   $change_words = array(0 => '', 1 => 'One', 2 => 'Two',
     3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
     7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
     10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
     13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
     16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
     19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
     40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
     70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');
    $here_digits = array('', 'Hundred','Thousand','Lakh', 'Crore');
    while( $x < $count_length ) {
      $get_divider = ($x == 2) ? 10 : 100;
      $amount = floor($num % $get_divider);
      $num = floor($num / $get_divider);
      $x += $get_divider == 10 ? 1 : 2;
      if ($amount) {
       $add_plural  = (($counter = count($string)) && $amount > 9) ? 's' : null;
       $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
       $string []   = ($amount < 21) ? $change_words[$amount].' '. $here_digits[$counter]. $add_plural.' 
       '.$amt_hundred:$change_words[floor($amount / 10) * 10].' '.$change_words[$amount % 10]. ' 
       '.$here_digits[$counter].$add_plural.' '.$amt_hundred;
        }
   else $string[] = null;
   }
   $implode_to_Rupees = implode('', array_reverse($string));
   $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 
   " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';
   return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;
}
?>

<!-- <style>
	table {
	  border-collapse: collapse;
	}

	table, td, th {
	  border: 1px solid black;
	}
</style> -->


	<link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>




<div id="page_print">
	<div id="print_header">
 	</div>
 	<div id="print_body">
		<div class="full_page">
		<div class="container">
	  <table width="100%">
		 <tr>
			<td id="tblu" style="text-align:center;background-color:darkred;font-weight: bold;color:white;font-size:10px;"><h4>TAX INVOICE</h4></td>
		 </tr>
		 <tr>
		 	<?php
		 	$sql= mysqli_query($con,"SELECT x.*,y.organisation FROM prj_billprint x,prj_organisation y WHERE x.id='$view_id' AND x.orgn=y.id ORDER BY organisation");
				$row = mysqli_fetch_object($sql);
		 	?>
			<td id="tblu" style="text-align:center;background-color:darkred;color:white;"><p><h5><?php echo $row->organisation;?> </h5></p></td>
		 </tr>
		  <tr>
			<td id="tblu" style="text-align:center;background-color:darkred;color:white;"><p style="font-size:90%;"><b>A/24, BDA, ANANTA VIHAR, PHASE II, POKHARIPUT, BHUBANESWAR, ODISHA - 751020</b></p></td>
		 </tr>
	    </table>
	    <div style="border:1px solid black;">
	    <table width="100%" class="table table-striped">
		 <tr>
			<td>ORG NAME</td>
			<td><?php echo $row->organisation;?></td>
			<?php
			$sql_inv = mysqli_query($con,"SELECT x.bill_type,x.req_no,y.* FROM prj_billprint x,prj_valuation y WHERE x.project_id=y.project_id AND x.sp_id=y.subprj_id AND x.id='$view_id'");
			$fetch_inv = mysqli_fetch_object($sql_inv);
			?>
			<td>INV NO.</td>
			<td>
				<?php
					if($fetch_inv->bill_type == '1'){
						echo $fetch_inv->main_bill_name.$fetch_inv->req_no;
					}elseif ($fetch_inv->bill_type == '2') {
						echo $fetch_inv->supl_bill_name.$fetch_inv->req_no;
					}else{
						echo $fetch_inv->trial_bill_name.$fetch_inv->req_no;
					}
				?>
			</td>
			<td>DATE</td>
			<td><?php echo $fetch_inv->created_on;?></td>
		 </tr>
		 <tr>
		 	<?php
		 	$sql_add = mysqli_query($con,"SELECT x.*,z.* FROM pur_address x,prj_billprint z  WHERE x.addrss_type='Billing Address' AND x.sid=z.billing_from AND z.id='$view_id'");
		 	$fetch_add = mysqli_fetch_object($sql_add);
		 	?>
		 	<td>BILL ADDRESS</td>
			<td><?php echo $fetch_add->addrs_1.",". $fetch_add->addrs_2.",".$fetch_add->addrs_3;?></td>
			<?php
				$sql_wono = mysqli_query($con,"SELECT x.*,z.sp_name,y.* FROM prj_billprint x,prj_order y,prj_order_details z  WHERE x.project_id=y.project_name AND y.unique_id=z.unique_id AND z.sp_name=x.sp_id AND x.id='$view_id'");
		 		$fetch_wono = mysqli_fetch_object($sql_wono);
			?>
			<td>WO- NO.</td>
			<td><?php echo $fetch_wono->pono;?></td>
			<td>DATE</td>
			<td><?php echo $fetch_wono->loa_date;?></td>
		 </tr>
		 <tr>	
			<td></td>
			<td></td>
			<td>AGMT NO.</td>
			<td>AUTO</td>
			<td>DATE</td>
			<td>AUTO</td>
		 </tr>
		 <tr>	
			<td>GSTIN NO.</td>
			<td><?php echo $fetch_add->gst_no?></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
		 </tr>
		 <tr>	
			<td>CONTACT NO.</td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
		 </tr>
		 <tr>	
			<td>Email:</td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
		 </tr>
	    </table>
	</div>
	<div class="col-lg-12" style="border: 1px solid black;margin-top:5px;">
		<div class="row">
			<div class="col-lg-6">
				<table width="100%" class="table table-striped">
					<tr>
						<th style="text-align: center;" colspan="2">CONSIGNEE BILLING DETAILS</th>
					</tr>
					<?php
					$sql_client = mysqli_query($con,"SELECT * FROM prj_billprint WHERE id ='$view_id'");
					$fetch_client = mysqli_fetch_object($sql_client);
					?>
					<tr>
						<td>CLIENT NAME</td>
						<td><?php echo $fetch_client->client_name;?></td>
					</tr>
					<tr>
						<td>ADDRESS</td>
						<td><?php echo $fetch_client->address;?></td>
					</tr>
					<tr>
						<td>GSTIN NO</td>
						<td><?php echo $fetch_client->gst_no;?></td>
					</tr>
					<tr>
						<td>CONTACT PERSON</td>
						<td>AUTO</td>
					</tr>
					<tr>
						<td>CELL</td>
						<td><?php echo $fetch_client->cell;?></td>
					</tr>
				</table>
			</div>
			<div class="col-lg-6">
				<table width="100%" class="table table-striped">
					<tr>
						<th style="text-align: center;" colspan="2">CONSIGNEE SHIPPING DETAILS</th>
					<tr>
						<td>CLIENT NAME</td>
						<td><?php echo $fetch_client->client_name;?></td>
					</tr>
					<tr>
						<td>ADDRESS</td>
						<td><?php echo $fetch_client->address;?></td>
					</tr>
					<tr>
						<td>GSTIN NO</td>
						<td><?php echo $fetch_client->gst_no;?></td>
					</tr>
					<tr>
						<td>CONTACT PERSON</td>
						<td>AUTO</td>
					</tr>
					<tr>
						<td>CELL</td>
						<td><?php echo $fetch_client->cell;?></td>
					</tr>
				</table>
			</div>
		</div>
	</div>

	<div style="margin-top:5px;border:1px solid black;">
	    <table width="100%" class="table table-bordered">
		<tr>
			<td rowspan="2">SL.NO</td>
			<td rowspan="2">PARTICULARS</td>
			<td rowspan="2">HSN/SAC</td>
			<td rowspan="2">QTY</td>
			<td rowspan="2">UOM</td>
			<td rowspan="2">RATE</td>
			<td colspan="2">IGST</td>
			<td colspan="2">CGST</td>
			<td colspan="2">SGST</td>
			<td rowspan="2">GST AMT</td>
			<td rowspan="2">TOTAL AMT</td>
		</tr>
		<tr>
			<td>%</td>
			<td>AMT</td>
			<td>%</td>
			<td>AMT</td>
			<td>%</td>
			<td>AMT</td>
		</tr>
		<?php
			$i = 1;
			if($fetch_client->bill_type != '3'){
				$sql_amt_details = mysqli_query($con,"SELECT x.`unique_id`,y.* FROM prj_billprint x,prj_amt_details y WHERE x.`unique_id` = y.`unique_id` AND x.`id` = '$view_id'");
			}else{
				$sql_amt_details = mysqli_query($con,"SELECT x.`unique_id`,y.* FROM prj_billprint x,prj_amt_trial_details y WHERE x.`unique_id` = y.`unique_id` AND x.`id` = '$view_id'");
			}
			while($fetch_amt = mysqli_fetch_object($sql_amt_details)){
		?>
		<tr>
			<td><?php echo $i;?></td>
			<td><?php echo $fetch_amt->bms_desc;?></td>
			<td>AUTO</td>
			<td><?php echo $fetch_amt->total_unit;?></td>
			<td>AUTO</td>
			<td><?php echo $fetch_amt->rate;?></td>
			<td>
				<?php
					$sql_gstslab = mysqli_query($con,"SELECT gstslab FROM fin_gst_slab y WHERE id='$fetch_amt->igst'");
					$fetch_igst  = mysqli_fetch_object($sql_gstslab);
					echo $fetch_igst->gstslab;
				?>
			</td>
			<?php
				$sql_gstslab1 = mysqli_query($con,"SELECT gstslab FROM fin_gst_slab y WHERE id='$fetch_amt->cgst'");
				$fetch_cgst   = mysqli_fetch_object($sql_gstslab1);

				$sql_gstslab2 = mysqli_query($con,"SELECT gstslab FROM fin_gst_slab y WHERE id='$fetch_amt->sgst'");
				$fetch_sgst   = mysqli_fetch_object($sql_gstslab2);
			?>
			<td><?php echo $fetch_amt->igst;?></td>
			<td><?php echo $fetch_cgst->gstslab;?></td>
			<td><?php echo $fetch_amt->cgst;?></td>
			<td><?php echo $fetch_sgst->gstslab;?></td>
			<td><?php echo $fetch_amt->sgst;?></td>
			<td><?php echo $fetch_amt->gst_val;?></td>
			<td><?php echo $fetch_amt->amount;?></td>
		</tr>
		<?php $i++;} ?>
		<tr>
			<?php
				if($fetch_client->bill_type != '3'){

					$sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$view_id'");
				}else{
					$sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_trial_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$view_id'");
				}
				$fetch_total = mysqli_fetch_object($sql_total);
			?>
			<td>TOTAL</td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td colspan="2"><?php echo $fetch_total->sum_igst;?></td>
			<td colspan="2"><?php echo $fetch_total->sum_cgst;?></td>
			<td colspan="2"><?php echo $fetch_total->sum_sgst;?></td>
			<td><?php echo $fetch_total->sum_gst_amt;?></td>
			<td><?php echo $fetch_total->sum_amt;?></td>
		</tr>
		<tr>
			<td colspan="14">AMOUNT IN WORDS:<?php echo AmountInWords($total);?></td>
		</tr>    		
	</table>
</div>
	    <div class="col-lg-12" style="margin-top: 5px;border: 1px solid black;">
	    	<div class="row">
	    		<div class="col-lg-7">
			    	<h5>Terms & Conditions:</h5><br>
			    	<h6>1:All Disputes are subjected to Jorhat jurisdiction only.</h6>
			    	<h6>2:Our responsibility ceases after delivery if goods from our workshop.</h6>
			    </div>
	    		<div class="col-lg-5">
	    			<div style="float:right;padding-top:20px;">
				    	<h5 style="">For Surya International</h5>
				    	<h5 style="padding-top: 20px;">Authorised Signatory</h5><br>
				    </div>
	    		</div>
	    	</div>
	    </div>	
	</div>
	</div>
</div>
<?php
	$html = ob_get_contents();
	ob_end_clean();
	//echo $html;
	// send the captured HTML from the output buffer to the mPDF class for processing.
	$mpdf->WriteHTML($html);
	// D is for download, I is for browser output, F is for local save, S is to return as string.
	$mpdf->Output('BillPDF-'.date("Ymdhis").'.pdf', 'D'); 
	exit;
?>