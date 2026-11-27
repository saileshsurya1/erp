<?php
require_once('../auth.php');
require_once('../config.php'); 
include_once("mpdf/mpdf.php");
?>
<?php
if(isset($_REQUEST['bill_id']))
{
	$bill_id = $_REQUEST['bill_id'];
	//echo $bill_id;
	if ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '13'){

		if(isset($_GET['approve'])){
 	$sql_update = mysqli_query($con,"UPDATE prj_billprint SET first_approve_status='1',inv_no='$_GET[inv]',dated='$_GET[dte]' WHERE id='$bill_id'");

 //echo "UPDATE prj_billprint SET second_approve_status='1',inv_no='$_GET[inv]' WHERE id='$bill_id'";
 }

	//$sql_update = mysqli_query($con,"UPDATE prj_billprint SET first_approve_status='1',second_approve_status='0' WHERE id='$bill_id'");
}


header('location:bill_list_approve.php');
}


if(isset($_REQUEST['bill_ids']))
{
	$bill_id = $_REQUEST['bill_ids'];
	
	
	//$sql_update = mysqli_query($con,"UPDATE prj_billprint SET first_approve_status='1',second_approve_status='0' WHERE id='$bill_id'");

if ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '18') {

	$sql_update = mysqli_query($con,"UPDATE prj_billprint SET second_approve_status='1' WHERE id='$bill_id'");
	
}

header('location:bill_list_approve.php');
}
?>
		<?php
if(isset($_REQUEST['bill_rchk_id']))
{
	$bill_rchk_id = $_REQUEST['bill_rchk_id'];
	if ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '13') {

	$sql_update = mysqli_query($con,"UPDATE prj_billprint SET first_approve_status='2',update_status='0' WHERE id='$bill_rchk_id'");
}
if ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '18') {

	$sql_update = mysqli_query($con,"UPDATE prj_billprint SET second_approve_status='2',first_approve_status='0',update_status='0'  WHERE id='$bill_rchk_id'");
}
header('location:bill_list_approve.php');
}
?>
<?php
if(isset($_REQUEST['bill_hold_id']))
{
	$bill_hold_id = $_REQUEST['bill_hold_id'];
	if ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '13') {

	$sql_update = mysqli_query($con,"UPDATE prj_billprint SET first_approve_status='3' WHERE id='$bill_hold_id'");
}
if ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '18') {

	$sql_update = mysqli_query($con,"UPDATE prj_billprint SET second_approve_status='3' WHERE id='$bill_hold_id'");
}
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Bill List Approve: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
         <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
 <!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>

        <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
    
    <link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<body>
	<?php
	if(isset($_GET['view_id'])){
		$view_id = $_GET['view_id'];
	}
	function AmountInWords($amount)
{
   $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
   // Check if there is any number after decimal
   $amt_hundred = null;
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
       $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;
       $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
       $string [] = ($amount < 21) ? $change_words[$amount].' '. $here_digits[$counter]. $add_plural.' 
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
	<div id="page_print">
 <div id="print_header">
 	<span style="float:right;">
					<button onClick="window.location.href='bill_list_approve.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
				</span>	
 </div>
 <div id="print_body">
 <div class="full_page">
<div class="container">
	  <table width="100%">
	  	<?php $sql_inv = mysqli_query($con,"SELECT * FROM prj_billprint WHERE first_approve_status='0' AND second_approve_status='0' AND id='$view_id'");
			
			$cnt = mysqli_num_rows($sql_inv);
			if($cnt > 0){
			?>

		 <tr>
			<td style="text-align:center;font-weight: bold;color:black;font-size:10px;"><h4>TAX INVOICE</h4></td>
		 </tr>
		<?php }?>
		 <tr>
		 	<?php
		 	$sql= mysqli_query($con,"SELECT x.*,y.organisation FROM prj_billprint x,prj_organisation y WHERE x.id='$view_id' AND x.orgn=y.id ORDER BY organisation");
				$row = mysqli_fetch_object($sql);
		 	?>
			<td style="text-align:center;color:black;font-weight:bold;"><p><h5><?php echo $row->organisation;?> </h5></p></td>
		 </tr>
		  <tr>
			<td style="text-align:center;color:black;"><p style="font-size:90%;"><b>A/24, BDA, ANANTA VIHAR, PHASE II, POKHARIPUT, BHUBANESWAR, ODISHA - 751020</b></p></td>
		 </tr>
	    </table>
	    <div style="border:1px solid black;">
	    <table width="100%" class="table table-striped">
		 <tr>
			<td>ORG NAME</td>
			<td><?php echo $row->organisation;?></td>
			<?php
			// $sql_inv = mysqli_query($con,"SELECT x.bill_type,x.req_no,y.* FROM prj_billprint x,prj_valuation y WHERE x.project_id=y.project_id AND x.sp_id=y.subprj_id AND x.id='$view_id'");
			// $fetch_inv = mysqli_fetch_object($sql_inv);
			$sql_inv = mysqli_query($con,"SELECT * FROM prj_billprint WHERE first_approve_status='0' AND second_approve_status='0' AND id='$view_id'");
			
			$cnt = mysqli_num_rows($sql_inv);
			if($cnt > 0){
			?>
			<form method="GET" id="ss" action="">
				<input type="hidden" name="bill_id" value="<?php echo $view_id;?>">
			<td>INV NO.</td>

			<td>
				<!-- <?php
				if($fetch_inv->bill_type == '1'){
					echo $fetch_inv->main_bill_name.$fetch_inv->req_no;
				}elseif ($fetch_inv->bill_type == '2') {
					echo $fetch_inv->supl_bill_name.$fetch_inv->req_no;
				}else{
					echo $fetch_inv->trial_bill_name.$fetch_inv->req_no;
				}
				?> -->
				<input type="text" name="inv" class="form-control" required autocomplete="off">

			</td>
			<td>DATE</td>
			<td><!-- <?php echo $fetch_inv->created_on;?> -->
				<input type="date" name="dte" class="form-control" required autocomplete="off">
			</td>
		</form>
		<?php }?>
		<?php
			// $sql_inv = mysqli_query($con,"SELECT x.bill_type,x.req_no,y.* FROM prj_billprint x,prj_valuation y WHERE x.project_id=y.project_id AND x.sp_id=y.subprj_id AND x.id='$view_id'");
			// $fetch_inv = mysqli_fetch_object($sql_inv);
			$sql_invno = mysqli_query($con,"SELECT * FROM prj_billprint WHERE first_approve_status='1' AND second_approve_status='0' AND id='$view_id'");
			
			$cnts = mysqli_num_rows($sql_invno);
			$fetch_novno = mysqli_fetch_object($sql_invno);
			if($cnts > 0){
			?>
			
			<td>INV NO.</td>

			<td>
				<?php echo $fetch_novno->inv_no;?>

			</td>
			<td>DATE</td>
			
		    <td>
				<?php echo $fetch_novno->dated;?>

			 </td>
			<td>
		<?php }?>
			
		 </tr>
		 <tr>
		 	<?php
		 	$sql_add = mysqli_query($con,"SELECT x.*,z.* FROM pur_address x,prj_billprint z  WHERE x.addrss_type='Billing Address' AND x.sid=z.billing_from AND z.id='$view_id'");
		 	$fetch_add = mysqli_fetch_object($sql_add);
		 	?>
		 	<td>BILL ADDRESS</td>
			<td><?php echo $fetch_add->addrs_1.",". $fetch_add->addrs_2.",".$fetch_add->addrs_3;

			?></td>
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
			<td></td>
			<td>DATE</td>
			<td></td>
		 </tr>
		 <tr>	
			<td>GSTIN NO.</td>
			<td><?php echo $fetch_add->gstn_no?></td>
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
	<div class="col-sm-12" style="border: 1px solid black;margin-top:5px;">
	    		<div class="row">
	    			<div class="col-sm-6">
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
	    						<td>GSTIN NO.</td>
	    						<td><?php echo $fetch_client->gst_no;?></td>
	    					</tr>
	    		<!--		<tr>
	    						<td>CONTACT PERSON</td>
	    						<td>AUTO</td>
	    					</tr>-->
	    					<tr>
	    						<td>PHONE NO.</td>
	    						<td><?php echo $fetch_client->cell;?></td>
	    					</tr>
	    				</table>
	    			</div>
	    			   			<div class="col-sm-6">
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
	    					<!--	<td>CONTACT PERSON</td>
	    						<td>AUTO</td>-->
	    					</tr>
	    					<tr>
	    						<td>PHONE NO.</td>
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
	    			<td rowspan="2">TAXABLE AMOUNT</td>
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
	    		$sql_amt_details = mysqli_query($con,"SELECT x.unique_id,y.* FROM prj_billprint x,prj_amt_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id'");
	    	}else{
	    			$sql_amt_details = mysqli_query($con,"SELECT x.unique_id,y.* FROM prj_billprint x,prj_amt_trial_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id'");

	    	}
	    		while($fetch_amt = mysqli_fetch_object($sql_amt_details)){
	    		?>
	    		<tr>
	    			<td><?php echo $i;?></td>
	    			<td><?php echo $fetch_amt->bms_desc;?></td>
	    			<td></td>
	    			<td><?php echo $fetch_amt->total_unit;?></td>
	    			<td></td>
	    			<td><?php echo $fetch_amt->rate;?></td>
	    			<td><?php echo $get_taxamount = $fetch_amt->rate*$fetch_amt->total_unit;?></td>
	    			<td><?php
	    				$sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_amt->igst'");
	    				$fetch_igst = mysqli_fetch_object($sql_gstslab);
	    			?>
	    				<?php echo $fetch_igst->gstslab;?>
	    					
	    				</td>
	    				<?php
	    				$sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_amt->cgst'");
	    				
	    				$fetch_cgst = mysqli_fetch_object($sql_gstslab1);
	    				$sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_amt->sgst'");
	    				
	    				$fetch_sgst = mysqli_fetch_object($sql_gstslab2);
	    			?>
	    			<td><?php $am =  $fetch_amt->total_unit * $fetch_amt->rate * $fetch_igst->intstrate / 100;
	    					//echo $am;
	    			?>
	    			<span id="ss<?php echo $i;?>" class="ss"><?php echo $am;?></span>	

	    			</td>
	    			<script>
	    				$(document).ready(function(){
	    					var sum = 0;
	    					var num = 0;
	    					var mum = 0;
	    					$('.ss').each(function(){
	    						sum +=parseFloat($(this).text());
	    						//alert(sum);
	    						$('#igs').text(sum);
	    					});
	    					$('.cg').each(function(){
	    						num +=parseFloat($(this).text());
	    						//alert(num);
	    						$('#cgs').text(num);
	    					});

	    					$('.sg').each(function(){
	    						mum +=parseFloat($(this).text());
	    						//alert(mum);
	    						$('#sgs').text(mum);
	    					});
	    				})
	    			</script>
	    			<td><?php echo $fetch_cgst->gstslab;?></td>
	    			<td><?php 
	    			$am =  $fetch_amt->total_unit * $fetch_amt->rate * $fetch_cgst->intstrate / 100;
	    					
	    			?>
	    				<span  class="cg"><?php echo $am;?></span>	
	    			</td>
	    			<td><?php echo $fetch_sgst->gstslab;?></td>
	    			<td><?php //echo $fetch_amt->sgst;
	    				$am =  $fetch_amt->total_unit * $fetch_amt->rate * $fetch_sgst->intstrate / 100;
	    					//echo $am;
	    			?>
	    				<span  class="sg"><?php echo $am;?></span>	
	    			</td>
	    			<td><?php echo $fetch_amt->gst_val;?></td>
	    			<td><?php echo $fetch_amt->amount;?></td>


	    		</tr>
	    		<?php $i++;} ?>
	    			<tr>
	    				<?php
	    				if($fetch_client->bill_type != '3'){

	    				$sql_total = mysqli_query($con,"SELECT  SUM(x.total_unit) AS totalunit,SUM(x.rate) AS sum_rate,SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$view_id'");
	    			}else{
	    				$sql_total = mysqli_query($con,"SELECT  SUM(x.total_unit) AS totalunit,SUM(x.rate) AS sum_rate, SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_trial_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$view_id'");
	    			}
	    				$fetch_total = mysqli_fetch_object($sql_total);
	    				?>
	    				<td>TOTAL</td>
	    				<td></td>
	    				<td></td>
	    				<td></td>
	    				<td></td>
	    				<td></td>
	    				<td><?php echo $get_amount= $fetch_total->sum_amt-$fetch_total->sum_gst_amt ?></td>
	    				<td colspan="2"><!-- <?php echo $fetch_total->sum_igst;?> -->
	    					<span id="igs" style="float: right;"></span>
	    				</td>
	    				
	    				<td colspan="2"><!-- <?php echo $fetch_total->sum_cgst;?> -->
	    					<span id="cgs" style="float: right;"></span>
	    				</td>
	    				<td colspan="2"><!-- <?php echo $fetch_total->sum_sgst;?> -->
	    					<span id="sgs" style="float: right;"></span>
	    				</td>
	    				<td><?php echo $fetch_total->sum_gst_amt;?></td>
	    				<td><?php echo $fetch_total->sum_amt;$total=$fetch_total->sum_amt;?></td>
	    				
	    				
	    			</tr>
	    			<tr>
	    				<td colspan="14">AMOUNT IN WORDS :<?php echo AmountInWords($total);?></td>

	    			</tr>

	    		
	    	</table>
	    </div>
	    <div class="col-sm-12" style="margin-top:5px;border:1px solid black;">
	    <!-- 	Message : <p><?php echo $fetch_client->msg;?></p> -->
	    <table>
	    	<tr>
	    		<th>Note : </th>
	    	</tr>
	    	<tbody>
	    		<tr>
	    		<td><?php echo $fetch_client->msg;?></td>
	    	</tr>
	    	</tbody>
	    	
	    </table>

	    </div>
	    <div class="col-sm-12" style="margin-top: 5px;border: 1px solid black;">
	    	<div class="row">
	    		<div class="col-sm-7">
	    	<h5>Terms & Conditions:</h5><br>
	    	 <?php
	    					
	    					$sql_client = mysqli_query($con,"SELECT * FROM prj_billprint WHERE id ='$view_id'");
	    					$fetch_client = mysqli_fetch_object($sql_client);

	    					$prj_id = $fetch_client->project_id;
	    					$sub_prj_id = $fetch_client->sp_id;

                            $result = mysqli_query($con,"SELECT z.* FROM prj_order x,`prj_order_details` y,fin_customers z WHERE x.project_name = '$prj_id' AND y.`sp_name` = '$sub_prj_id' AND x.`unique_id`  = y.`unique_id` AND z.id=x.client_name");//companynm
	                        $fetch_query = mysqli_fetch_object($result);

                            $state_id	=$fetch_query->shpstate;

                            $get_state = mysqli_query($con,"SELECT * FROM prj_state WHERE id ='$state_id'");

                            $get_result = mysqli_fetch_object($get_state);

                            $statename = $get_result->sname;

             ?>           
	    	<h6>1:All Disputes are subjected to <?=$statename?> jurisdiction only.</h6>
	    	<h6>2:Our responsibility ceases after delivery if goods from our workshop.</h6>
	    	<?php
                    		if($fetch_client->first_approve_status == '1' && $fetch_client->second_approve_status == '0'){ 
                          ?>
                       
                       <a href="bill_appview.php?view_id=<?php echo $view_id;?>&bill_ids=<?php echo $view_id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;" >APPROVE</button></a>
                        
                     <?php }else{ ?>
 					 <button  class="btn btn-success btn-xs" style="font-weight: bold;" form="ss" name="approve" type="submit">APPROVE</button>
                     
                     <?php }
                        ?> 
                     
<!-- <a href="bill_appview.php?view_id=<?php echo $view_id;?>&bill_rchk_id=<?php echo $view_id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">Rechek</button>
 -->                        </a>
 <button  class="btn btn-primary btn-xs" style="font-weight: bold;" id="recheck">Recheck</button>
                         <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject">Reject</button>
                      <!--   <a href="bill_appview.php?view_id=<?php echo $view_id;?>&bill_hold_id=<?php echo $fetch_client->view_id;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">HOLD</button>
                        </a> -->
                        <script>

    $(document).on('click', '#reject', function(e) {
            swal({
              title: 'Message',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              preConfirm: (email) => {
                return new Promise((resolve) => {
                  setTimeout(() => {
                    if (email === 'example@email.com') {
                      swal.showValidationError(
                        'This email is already taken.'
                      )
                    }
                    resolve()
                  }, 2000)
                })
              },
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var rej_id = <?php echo $_GET['view_id'];?>;
                            //alert(msg);
                            if(msg != ''){
                                $.ajax({
                                    url:'check_reject_msg.php',
                                    data:{message:msg,reject_id:rej_id},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        //$('#spid').html(sd);
                                      //alert(sd);
                                      window.location.href='bill_list_approve.php';
                                    }

                                });
                            }
                      

                swal({
                  type: 'success',
                  title: "<b style='color:red;'>The Request Rejected!</b>",
                  html: 'Your Submitted Message: ' + result.value
                })
                
              }
            });

        });
</script>

<script>

    $(document).on('click', '#recheck', function(e) {
            swal({
              title: 'Message',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              preConfirm: (email) => {
                return new Promise((resolve) => {
                  setTimeout(() => {
                    if (email === 'example@email.com') {
                      swal.showValidationError(
                        'This email is already taken.'
                      )
                    }
                    resolve()
                  }, 2000)
                })
              },
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var rechk_id = <?php echo $_GET['view_id'];?>;
                            //alert(mhsg);
                            if(msg != ''){
                                $.ajax({
                                    url:'check_recheck_msg.php',
                                    data:{message:msg,bill_rchk_id:rechk_id},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        //$('#spid').html(sd);
                                      //alert(sd);
                                      window.location.href='bill_list_approve.php';
                                    }

                                });
                            }
                      

                swal({
                  type: 'success',
                  title: "<b style='color:orange;'>The Request Rechecked!</b>",
                  html: 'Your Submitted Message: ' + result.value
                })
                
               // window.reload(true);
              }
            });

        });
</script>
	    	</div>
	    	<div class="col-sm-5">
	    		<div style="float:right;padding-top:20px;">
	    	<h5 style="">For <?php echo $row->organisation;?></h5>
	    	<h5 style="padding-top: 40px;">Authorised Signatory</h5><br>
	    	</div>
	    	</div>
	    	</div>
	    </div>

	    		
</div>
</div>
</div>
</div>
<div>
	<!-- <?php if($fetch_client->reject_msg != ''){ ?>
                        <label style="color:red;">Reason for Rejection : </label>
                        <div style="justify-content: center;"><?php //echo $fetch_client->reject_msg;?></div>
                        <?php
                      }
                        ?>
                        <?php if($fetch_client->recheck_msg != ''){ ?>
                        <label style="color:red;">Reason for Recheck : </label>
                        <div style="justify-content: center;"><?php echo $fetch_client->recheck_msg;?></div>
                        <?php
                      }
                        ?> -->
</div>
</body>
</html>

