<?php 
require_once('../config.php'); 
require_once('../auth.php');
require_once('collection_approver.php'); 
include_once("mpdf/mpdf.php");
include "function.php";

$db = new collectionFun($con);
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<!-- 
::Page Nomenclature::

# Module Name: Collection Module <Module name for which is it used>
# Page Name: cmc_appview.php <self page name>
# About Page: This page is used for to fetch the data from bill(its a view page of cmc bill)and also for Approval.
        
# Creation By: Ashutosh Mohanty <who created the page>
# Creation Date: 2020-10-4 <page creation date>

# Modification By: Sitesh Moharana <who recently modified this page>
# Modification Date:2020-11-11 <page modification date>

# Linked Page(s):  cmc_billprint_request.php<pages name that link with this page>
# Database Tables: prj_project,prj_subproject,coll_cmc_billprint,coll_cmc_amt_details,coll_cmc_list_details <tables name that link with this page>

-->
<?php
if(isset($_REQUEST['bill_id']))
{
	$bill_id = $_REQUEST['bill_id'];

	//echo $bill_id;
	if ($_SESSION['ERP_SESS_ID'] == '461' || $_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '18'){

	$sql_update = mysqli_query($con,"UPDATE coll_cmc_billprint SET first_approve_status='1',second_approve_status='0' WHERE id='$bill_id'");
	//echo"UPDATE coll_cmc_billprint SET first_approve_status='1',second_approve_status='0' WHERE id='$bill_id'";
	//exit();
}
if ($_SESSION['ERP_SESS_ID'] == '89' || $_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '13'){

	//$sql_update = mysqli_query($con,"UPDATE coll_cmc_billprint SET second_approve_status='1' WHERE id='$bill_id'");
	if(isset($_GET['approve'])){
 	$sql_update = mysqli_query($con,"UPDATE coll_cmc_billprint SET second_approve_status='1',inv_no='$_GET[inv]',dated='$_GET[dte]' WHERE id='$bill_id'");

 	$sql = mysqli_query($con,"SELECT unique_id FROM coll_cmc_billprint WHERE id = '$bill_id'");
 	$fetch_sql = mysqli_fetch_object($sql);
 	mysqli_query($con,"UPDATE coll_cmc_list_details SET app_status='1' WHERE unique_id='$fetch_sql->unique_id'");
 //echo "UPDATE coll_cmc_billprint SET second_approve_status='1',inv_no='$_GET[inv]' WHERE id='$bill_id'";
 }
}
 
header('location:cmc_bill_list_approve.php');
}
?>
		<?php
if(isset($_REQUEST['bill_rchk_id']))
{
	$bill_rchk_id = $_REQUEST['bill_rchk_id'];
	if ($_SESSION['ERP_SESS_ID'] == '461' || $_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '18') {

	$sql_update = mysqli_query($con,"UPDATE coll_cmc_billprint SET first_approve_status='2',update_status='0' WHERE id='$bill_rchk_id'");
}
if ($_SESSION['ERP_SESS_ID'] == '89' || $_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '13') {


	$sql_update = mysqli_query($con,"UPDATE coll_cmc_billprint SET second_approve_status='2',first_approve_status='0',update_status='0'  WHERE id='$bill_rchk_id'");
}
header('location:cmc_bill_list_approve.php');
}
?>
		<?php
if(isset($_REQUEST['bill_hold_id']))
{
	$bill_hold_id = $_REQUEST['bill_hold_id'];
if ($_SESSION['ERP_SESS_ID'] == '461' || $_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '18') {

	$sql_update = mysqli_query($con,"UPDATE coll_cmc_billprint SET first_approve_status='3' WHERE id='$bill_hold_id'");
}
if ($_SESSION['ERP_SESS_ID'] == '89' || $_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '13') {


	$sql_update = mysqli_query($con,"UPDATE coll_cmc_billprint SET second_approve_status='3' WHERE id='$bill_hold_id'");
}
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>VIEW</title>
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
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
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
</head>

<body>
	<?php
	if(isset($_GET['view_id'])){
		$view_id = $_GET['view_id'];
	}
	if ( isset($_GET['msg']) ) 
  {
      if ( $_GET['msg']=='1' ) 
      {
          ?>
              <div class="alert alert-success alert-dismissible">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                  <strong>Successfully!</strong> Updated Status.
              </div>
          <?php
      }

      if ( $_GET['msg']=='2' ) 
      {
          ?>
              <div class="alert alert-danger alert-dismissible">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                  <strong>Unable to !</strong> Updated Status.
              </div>
          <?php
      }

      if ( $_GET['msg']=='3' ) 
      {
          ?>
              <div class="alert alert-warning">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                  <strong>Invoice Number!</strong> Already Exist.
              </div>
          <?php
      }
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
					<a onClick="javascript:history.go(-1)" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
				</span>	
 </div>
 <div id="print_body">
 <div class="full_page">
<div class="container">
	  <table width="100%">
		<?php $sql_inv = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE id='$view_id'");
			
			$cnt = mysqli_num_rows($sql_inv);
			if($cnt > 0){
			?>

		 <tr>
			<td style="text-align:center;font-weight: bold;color:black;font-size:10px;"><h4>PROFORMA INVOICE</h4></td>
		 </tr>
		<?php }?>
		 <tr>
		 	<?php
		 	$sql= mysqli_query($con,"SELECT x.*,y.organisation FROM coll_cmc_billprint x,prj_organisation y WHERE x.id='$view_id' AND x.orgn=y.id ORDER BY organisation");
				$row = mysqli_fetch_object($sql);
				$unique_id=$row->unique_id;
		 	?>
			<td style="text-align:center;font-weight:bold;color:black;"><p><h5><?php echo $row->organisation;?> </h5></p></td>
		 </tr>
		  <tr>
			<td style="text-align:center;color:black;"><p style="font-size:90%;"><b>A/24, BDA, ANANTA VIHAR, PHASE II, POKHARIPUT, BHUBANESWAR, ODISHA - 751020</b></p></td>
		 </tr>
	    </table>
	    <div style="border:1px solid black;">
	    <table width="100%" class="table table-striped">
		 <tr>
			<td>ORG NAME</td>
			<td><b><?php echo $row->organisation;?></b></td>
			 <?php
			//$sql_inv = mysqli_query($con,"SELECT x.bill_type,x.req_no,y.* FROM coll_cmc_billprint x,prj_valuation y WHERE x.project_id=y.project_id AND x.sp_id=y.subprj_id AND x.id='$view_id'");
			//$fetch_inv = mysqli_fetch_object($sql_inv);
			$sql_inv = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE id='$view_id'");
			
			$cnt = mysqli_num_rows($sql_inv);
			if($cnt > 0){
			?>

			
		<?php }?>
		 </tr>
		 <tr>
		 	<?php
		 	$sql_add = mysqli_query($con,"SELECT x.*,z.* FROM pur_address x,coll_cmc_billprint z  WHERE x.addrss_type='Billing Address' AND x.sid=z.billing_from AND z.id='$view_id'");
		 	$fetch_add = mysqli_fetch_object($sql_add);
		 	?>
		 	<td>BILL ADDRESS</td>
			<td><?php echo $fetch_add->addrs_1.",". $fetch_add->addrs_2.",".$fetch_add->addrs_3;

			?></td>
			<?php
			$sql_wono = mysqli_query($con,"SELECT x.*,z.sp_name,y.* FROM coll_cmc_billprint x,prj_order y,prj_order_details z  WHERE x.project_id=y.project_name AND y.unique_id=z.unique_id AND z.sp_name=x.sp_id AND x.id='$view_id'");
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
	    					$sql_client = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE id ='$view_id'");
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
	    						<td><?php echo $fetch_client->conprsnm;?></td>
	    					</tr>
	    					<tr>
	    						<td>CELL</td>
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
	    						<td>CONTACT PERSON</td>
	    						<td><?php echo $fetch_client->conprsnm;?></td>
	    					</tr>
	    					<tr>
	    						<td>CELL</td>
	    						<td><?php echo $fetch_client->cell;?></td>
	    					</tr>
	    				</table>
	    			</div>
	    		</div>
	    		
	    	</div>

	   	<script type="text/javascript">
	   		$(document).ready(function(){
	   			var sum = 0;
	   			$('.qnty').each(function(){
	   				//alert($(this).val());
	   				sum+=parseFloat($(this).text()); 
	   			})
	   			$('#t_unit').text(sum);
	   		})
	   	</script>
	    <div  style="margin-top:5px;border:1px solid black;">
	    <!-- 	Message : <p><?php echo $fetch_client->msg;?></p> -->
	    <table class="table table-bordered">
	    	<tr>
	    		<td>PARTICULARS</td>
	    		<td>UOM</td>
	    		<td>HSN</td>
	    		<td>QTY</td>
	    		<td>RATE</td>
	    		<td>TAXABLE AMOUNT</td>
	    		<td>IGST</td>
	    		<td>CGST</td>
	    		<td>SGST</td>
	    		<td>GST AMOUNT</td>
	    		<td>AMOUNT</td>
	    	</tr>
	    	<tbody>
	    		<tr>
	    		<td>
	    			<?php
	    			$query="SELECT x.project_id,x.sp_id,y.* FROM coll_cmc_billprint x,coll_cmc_amt_details_temp y WHERE x.unique_id=y.unique_id AND x.id='$view_id'";
	    			$sql_rate = mysqli_query($con,$query);
	    				$fetch_rate = mysqli_fetch_object($sql_rate);
	    				$prj_id=$fetch_rate->project_id;
	    				$prj_sp_id=$fetch_rate->sp_id;
	    			$query1="SELECT manp_tow.*, bms_wm.bms_work, bms_wm.bms_work_desc, bms_wm.id AS bms_work_ID
													FROM prj_manpower_tow AS manp_tow
													LEFT JOIN prj_bms_work_mstr AS bms_wm ON manp_tow.unique_id = bms_wm.unique_id 
													WHERE manp_tow.project_id='".$prj_id."' AND manp_tow.sproject_id='".$prj_sp_id."' ";
	    			$all_bms_data = mysqli_query($con,$query1);
	    			$fetch_bms = mysqli_fetch_object($all_bms_data);

	    			$query2="SELECT z.uom,z.hsn_code FROM prj_bill_material x,prj_material_info y,prj_material z
	    				WHERE x.project_name='$prj_id' AND x.sub_id='$prj_sp_id' AND x.unique_id=y.unique_id AND y.material_name=z.id";
	    			$sql_ft = mysqli_query($con,$query2);
	    			$fetch_prj = mysqli_fetch_object($sql_ft);

	    			echo $fetch_bms->bms_work_desc;
	    			?>
	    		</td>
	    		<td><?php if(mysqli_num_rows($sql_ft)>0){echo $fetch_prj->uom;}?></td>
	    		<td><?php if(mysqli_num_rows($sql_ft)>0){echo $fetch_prj->hsn_code;}?></td>
	    		<td><span id="t_unit"></span></td>
	    		<td>
	    			<?php
	    				$sql_rate = mysqli_query($con,"SELECT y.* FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id'");
	    				$fetch_rate = mysqli_fetch_object($sql_rate);
	    				echo $fetch_rate->rate;

	    			?>
	    		</td>
	    		<td><span id="amnt"></span></td>
	    		<td>
						<span id="i_gst">
							<?php
							$sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_rate->igst'");
							if(mysqli_num_rows($sql_gstslab)>0){
							$fetch_igst = mysqli_fetch_object($sql_gstslab);
							echo trim($fetch_igst->gstslab,"IGST@");
							}else{
							$igst_per="0"."%";
              echo $igst_per;
							} 
							?>
						</span>
					</td>
					<td>
						<span id="c_gst">
							<?php 
							$sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_rate->cgst'");
							if(mysqli_num_rows($sql_gstslab1)>0){
							$fetch_cgst = mysqli_fetch_object($sql_gstslab1);
							echo trim($fetch_cgst->gstslab,"CGST@");
							}else{
							$cgst_per="0"."%";
              echo $cgst_per;
							} 
							?>
						</span>
					</td>
					<td>
						<span id="s_gst">
							<?php 
							$sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_rate->sgst'");
							if(mysqli_num_rows($sql_gstslab2)>0){
							$fetch_sgst = mysqli_fetch_object($sql_gstslab2);
							echo trim($fetch_sgst->gstslab,"SGST@");
							}else{
							$sgst_per="0"."%";
              echo $sgst_per;
							} 
							?>
						</span>
					</td>
	    		<td id="tgstmm"></td>
	    		<td id="tamt"></td>
	    	</tr>
	    	</tbody>
	    	
	    </table>

	    </div>
	    <div  style="margin-top:5px;border:1px solid black;">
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
	    	  
	    	<h6>1:All Disputes are subjected to Bhubaneswar,Odisha jurisdiction only.</h6>
	    	<h6>2:Our responsibility ceases after delivery if goods from our workshop.</h6>
	    		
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
                                    url:'check_cmc_reject_msg.php',
                                    data:{message:msg,reject_id:rej_id},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        //$('#spid').html(sd);
                                      //alert(sd);
                                      window.location.href='cmc_bill_list_approve.php';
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
                                    url:'check_cmc_recheck_msg.php',
                                    data:{message:msg,bill_rchk_id:rechk_id},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        //$('#spid').html(sd);
                                      //alert(sd);
                                      window.location.href='cmc_bill_list_approve.php';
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
	     			<div style="margin-top:5px;border:1px solid black;">
	    			<table class="table table-bordered">
	    		<tr>
	    			<td rowspan="2">SL.NO</td>
	    			<td rowspan="2">BLOCK</td>
	    			<td rowspan="2">GP</td>
	    			<td rowspan="2">VILLAGE</td>
	    			<td rowspan="2">FROM</td>
	    			<td rowspan="2">TO</td>
	    			<td rowspan="2">QTY</td>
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
	    	
	    		$sql_amt_details = mysqli_query($con,"SELECT x.unique_id,x.project_id,x.sp_id,y.* FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id'");
	    
	    		

	   
	    		while($fetch_amt = mysqli_fetch_object($sql_amt_details)){
	    		?>
	    		<tr>
	    			<td><?php echo $i;?></td>
	    			<td><?php 
	    			$sql_block = mysqli_query($con,"SELECT blockname FROM prj_block WHERE id='$fetch_amt->block'");
	    			$fetch_block = mysqli_fetch_object($sql_block);
	    			echo $fetch_block->blockname;
	    		?></td>
	    			<td>
	    				<?php 
	    			$sql_gp = mysqli_query($con,"SELECT gpname FROM prj_gpanchayat WHERE id='$fetch_amt->gp'");
	    			$fetch_gp = mysqli_fetch_object($sql_gp);
	    			echo $fetch_gp->gpname;
	    		?>
	    			</td>
	    			<td>
	    			<?php 
	    			$sql_vllg = mysqli_query($con,"SELECT villagename FROM prj_village WHERE id='$fetch_amt->village'");
	    			$fetch_vllg = mysqli_fetch_object($sql_vllg);
	    			echo $fetch_vllg->villagename;
	    			?> 
	    			</td>
	    				<td>
	    					<?php
	    					$sql_date = mysqli_query($con,"SELECT period FROM coll_cmc_list_details WHERE habitate LIKE '%$fetch_amt->habitate%' AND unique_no='$fetch_amt->uniq_no' AND unique_id= '$fetch_amt->unique_id' ORDER BY id ASC LIMIT 1");
	    					$fetch_date = mysqli_fetch_object($sql_date);
	    					$p_id=$fetch_amt->project_id;
	    					$s_id=$fetch_amt->sp_id;
	    					$first_period_dt=$fetch_date->period;
	    					$fetch_main_v = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'");
	    					if(mysqli_num_rows($fetch_main_v) >0)
								{
								$fetch_per = mysqli_fetch_object($fetch_main_v);
								$main_v_mode=$fetch_per->mode;
									if( $fetch_per->mode == 'Monthly')
										{
										$time_period = 1;
										}
										else if( $fetch_per->mode == 'Quarterly')
										{
										$time_period = 3;
										}
										else if( $fetch_per->mode == 'Half Yearly')
										{
										$time_period = 6;
										}
										else if( $fetch_per->mode == 'Yearly')
										{
										$time_period = 12;
										}
								//$time_period;
								$f_date=strtotime($first_period_dt);
								echo $f_dt=date("Y-m-d",strtotime(-$time_period.'month',$f_date));
								}
								
	    					?>
	    				</td>
	    					<td><?php
	    					$sql_date = mysqli_query($con,"SELECT period FROM coll_cmc_list_details WHERE habitate LIKE '%$fetch_amt->habitate%' AND unique_no='$fetch_amt->uniq_no' AND unique_id= '$fetch_amt->unique_id' ORDER BY id DESC LIMIT 1");
	    					$fetch_date = mysqli_fetch_object($sql_date);
	    					echo $fetch_date->period;
	    					?> </td>
	    			<td><span class="qnty"> <?php echo $fetch_amt->total_unit; $ttl_amnt=$fetch_amt->rate * $fetch_amt->total_unit;?></span></td>


	    			<td><?php echo $fetch_amt->rate;?></td>
	    			<td><?php echo number_format("$ttl_amnt",2);?></td>
	    			<td><?php
	    				$sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_amt->igst'");
	    				$fetch_igst = mysqli_fetch_object($sql_gstslab);
	    			?>
	    				<?php if($fetch_igst->gstslab!=""){echo trim($fetch_igst->gstslab,"IGST@");}else{$igst_per="0"."%";echo $igst_per; }?>
	    					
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
	    						var sum_val=sum.toFixed(2);
	    						$('#igs').text(sum_val);
	    						//$('#i_gst').text(sum_val);
	    					});
	    					$('.cg').each(function(){
	    						num +=parseFloat($(this).text());
	    						//alert(num);
	    						var num_val=num.toFixed(2);
	    						$('#cgs').text(num_val);
	    						//$('#c_gst').text(num_val);
	    					});

	    					$('.sg').each(function(){
	    						mum +=parseFloat($(this).text());
	    						//alert(mum);
	    						var mum_val=mum.toFixed(2);
	    						$('#sgs').text(mum_val);
	    						//$('#s_gst').text(mum_val);
	    					});
	    				})
	    			</script>
	    			<td><?php if($fetch_cgst->gstslab!=""){echo trim($fetch_cgst->gstslab,"CGST@");}else{$cgst_per="0"."%";echo $cgst_per; }?></td>
	    			<td><?php 
	    			$am1 =  $fetch_amt->total_unit * $fetch_amt->rate * $fetch_cgst->intstrate / 100;
	    					
	    			?>
	    				<span  class="cg"><?php echo $am1;?></span>	
	    			</td>
	    			<td><?php if($fetch_sgst->gstslab!=""){echo trim($fetch_sgst->gstslab,"SGST@");}else{$sgst_per="0"."%";echo $sgst_per; }?></td>
	    			<td><?php //echo $fetch_amt->sgst;
	    				$am2 =  $fetch_amt->total_unit * $fetch_amt->rate * $fetch_sgst->intstrate / 100;
	    					//echo $am;
	    			?>
	    				<span  class="sg"><?php echo $am2;?></span>	
	    			</td>
	    			<td><?php echo $fetch_amt->gst_val;?></td>
	    			<td><?php echo $fetch_amt->amount;?></td>


	    		</tr>
	    		<?php $i++;} ?>
	    			<tr>
	    				<?php
	    				

	    				$sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details x,coll_cmc_billprint y WHERE x.unique_id=y.unique_id AND y.id='$view_id'");
	    		
	    				$fetch_total = mysqli_fetch_object($sql_total);
	    				?>
	    				<td>TOTAL</td>
	    				<td></td>
	    				<td></td>
	    				<td></td>
	    				<td></td>
	    				<td></td>
	    				<td></td>
	    				<td></td>
	    				<td></td>
	    				<td colspan="2"><!-- <?php echo $fetch_total->sum_igst;?> -->
	    					<span id="igs" style="float:right;"></span>
	    				</td>
	    				
	    				<td colspan="2"><!-- <?php echo $fetch_total->sum_cgst;?> -->
	    					<span id="cgs" style="float:right;"></span>
	    				</td>
	    				<td colspan="2"><!-- <?php echo $fetch_total->sum_sgst;?> -->
	    					<span id="sgs" style="float:right;"></span>
	    				</td>
	    				<td><span id="t_sm_gst"><?php echo $fetch_total->sum_gst_amt;?></span></td>
	    				<td><span id="t_sm_amt"><?php echo $fetch_total->sum_amt;$total=$fetch_total->sum_amt;?></span></td>
	    			<script>
	    				$(document).ready(function(){
	    				var  total_gst_amt = 	$('#t_sm_gst').text();
	    					var total_amt_amout =$('#t_sm_amt').text();
	    					$('#tgstmm').text(total_gst_amt);
	    					$('#tamt').text(total_amt_amout);
	    					var amnt=total_amt_amout-total_gst_amt;
								$('#amnt').text(amnt.toFixed(2));
	    				})
	    			</script>
	    				
	    			</tr>
	    			<tr>
	    				<td colspan="16">AMOUNT IN WORDS :<?php echo AmountInWords($total);?></td>

	    			</tr>

	    		
	    	</table>
	    </div>
	    <?php
          $tab_type = $_GET['tabtype'];
          if(isset($_GET['billtype']) && $_GET['billtype']=='EI'){
          $sql1="SELECT * FROM coll_cmc_billprint_ei WHERE id='$view_id'";
          $sql_count_allreq = mysqli_query($con,$sql1);
          }else{
          $sql1="SELECT * FROM coll_cmc_billprint WHERE bill_type='PI' AND id='$view_id'";
          $sql_count_allreq = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE bill_type='PI' AND id='$view_id'");
        	}
          $fetch_client = mysqli_fetch_object($sql_count_allreq);
          $unique_id=$fetch_client->unique_id;
	    		if ( (in_array($sessionid, $first_approver['dept_head'])) || (in_array($sessionid, $second_approver['dept_head']))|| (in_array($sessionid, $third_approver['dept_head'])) ) 
                 {
                if ( $tab_type=='pending_bill' ) 
                {
                ?>
                    <div class="container" style="margin: 20px auto;">
                        <form method="POST" name="st_upd" id="st_upd" class="row" action="collection_webapi/cmc_update_sts_bpr.php">

                            

                            <div class="col-lg-3">
                                <label>Message</label>
                                <textarea class="form-control" name="msg_vw_page" id="msg_vw_page" required></textarea>
                            </div>
                            <?php if(isset($_GET["view_page"])){
                            $view_page=$_GET["view_page"];
                            ?>
                            
                            <input type="hidden" name="view_page" value="<?= $view_page; ?>">
                            <?php }?>
                            <input type="hidden" name="view_id" value="<?= $view_id; ?>">
                            <input type="hidden" name="bp_status" id="sts" value="">
                            <input type="hidden" name="unq_id" value="<?= $unique_id; ?>">
                            <input type="hidden" name="tab_type" value="<?= $tab_type; ?>">
                            <input type="hidden" name="bill_type_view" value="<?= $fetch_client->bill_type ?>">
                            <input type="hidden" name="update_status_view" value="1">
                        </form>
                      </div>
                      <div class="container" style="margin: 20px auto;">
                        <form action="" name="form1">
                            <div class="col-lg-3">
                                    <?php
                                    if ( in_array($sessionid, $first_approver['dept_head']) && $fetch_client->approve_status=='0' ) 
                                    {
                                        ?>
                                        <input type="button" class="btn btn-primary" name="status" value="APPROVE" onclick="Valid_Sub(1);">

                                        <input type="button" class="btn btn-warning" name="status" value="RECHECK" onclick="Valid_Sub(2);">

                                        <input type="button" class="btn btn-danger" name="status" value="REJECT" onclick="Valid_Sub(3);">
                                        <?php
                                    }

                                    if ( in_array($sessionid, $second_approver['dept_head']) && $fetch_client->approve_status=='1' ) 
                                    {
                                        ?>
                                        <input type="button" class="btn btn-primary" name="status" value="APPROVE" onclick="Valid_Sub(4);">

                                        <input type="button" class="btn btn-warning" name="status" value="RECHECK" onclick="Valid_Sub(5);">

                                        <input type="button" class="btn btn-danger" name="status" value="REJECT" onclick="Valid_Sub(6);">
                                        <?php
                                    }

                                    if ( in_array($sessionid, $third_approver['dept_head']) && $fetch_client->approve_status=='4' ) 
                                    {
                                        ?>
                                        <input type="button" class="btn btn-primary" name="status" value="APPROVE" onclick="Valid_Sub(7);">

                                        <input type="button" class="btn btn-warning" name="status" value="RECHECK" onclick="Valid_Sub(8);">

                                        <input type="button" class="btn btn-danger" name="status" value="REJECT" onclick="Valid_Sub(9);">
                                        <?php
                                    }
                                    ?>
                            </div>
                        </form>
                    </div>
                    <script type="text/javascript">
                    	function Valid_Sub(ststus){
                    		$('#sts').val(ststus);

                    		var msg=$('#msg_vw_page').val();

                    		if(msg==""){
                    			alert("Please Give Some Remark...");
                    			return false;
                    		}else{
                    			$('#st_upd').submit();
                    		}

                    		
                    	}
                    </script>
                <?php
                }
            }


            if ( $tab_type=='invoice_bill' ) 
            {
                if ( (in_array($sessionid, $first_approver['dept_head'])) || (in_array($sessionid, $second_approver['dept_head']))|| (in_array($sessionid, $third_approver['dept_head'])) ) 
                {
                ?>
                    <div class="container" style="margin: 20px auto;">
                        <form method="POST" class="row" action="collection_webapi/cmc_update_invoice_bpr.php">
                            
                            <?php 
                                $invoice_no = ($fetch_client->inv_no!='') ? $fetch_client->inv_no : '';
                                $invoice_date = ($fetch_client->invoice_date!='') ? $fetch_client->invoice_date : '';

                                $inv_no_read = ($fetch_client->inv_no!='') ? 'readonly' : '';
                                $inv_dt_read = ($fetch_client->invoice_date!='0000-00-00') ? 'readonly' : '';
                            ?>

                            <div class="col-lg-3" id="inv_no_div">
                                <label>Invoice No.</label> 
                                <input type="text" name="inv_no" class="form-control" value="<?= $invoice_no ?>" <?= $inv_no_read ?> autocomplete="off" required>
                            </div>

                            <div class="col-lg-3" id="inv_dt_div">
                                <label>Invoice Date</label> 
                                <input type="date" name="inv_dte" class="form-control" value="<?= $invoice_date ?>" <?= $inv_dt_read ?> autocomplete="off" required>
                            </div>
                            <?php if(isset($_GET["view_page"])){
                            $view_page=$_GET["view_page"];
                            ?>
                            
                            <input type="hidden" name="view_page" value="<?= $view_page; ?>">
                            <?php }?>
                            <input type="hidden" name="view_id" value="<?= $view_id; ?>">
                            <input type="hidden" name="unq_id" value="<?= $unique_id; ?>">
                            <input type="hidden" name="tab_type" value="<?= $tab_type; ?>">
                            <input type="hidden" name="bill_type_view" value="<?= $fetch_client->bill_type ?>">

                            <input class="btn btn-primary col-md-2" type="submit" name="update_invoice" value="UPDATE INVOICE">
                        </form>
                    </div>
                <?php
                }
            }
        ?>

        <div class="container approval_detail" >
            <?php
            $approve_detail = mysqli_query($con,"SELECT * FROM cmc_coll_billprint_aprv WHERE bilprnt_id='".$view_id."' AND unique_id='".$unique_id."' AND bill_type='".$fetch_client->bill_type."' ");
            if( $approve_detail->num_rows>0 )
            {
            	$rasised_by = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch_client->prprd_by_id."' ");
                $fetch_rasised_by = mysqli_fetch_object($rasised_by); 
                ?>
                <div class="col-lg-12">
                    <legend><h5><b>Approval Details: </b></h5></legend>
                    <table class="table table-bordered table-striped table-hover">
                      <thead style="background: #c3c3c3;">
                        <tr>
                          <th>Action</th>
                          <th>Actions By</th>
                          <th>Actions On</th>
                          <th>Message</th>
                          <th>Bill Type</th>
                        </tr>
                      </thead>
                      <tbody>

                      			<tr>
		                            <td><b>Raised By</b></td>
		                            <td><?php echo $fetch_rasised_by->fullname; ?></td>
		                            <td><?php echo date('d-m-Y', strtotime($fetch_client->created_date)); ?></td>
		                            <td><?php  echo $fetch_client->msg; ?></td>
		                            <td><?php  echo $fetch_client->bill_type; ?></td>
		                        </tr>
                        <?php 
                            while( $fetch_appv_det=mysqli_fetch_object($approve_detail) )
                            { 
                                $emp_name = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch_appv_det->aprvr_id."' ");
                                $res_emp_name = mysqli_fetch_object($emp_name); 

                            ?>
                                <tr>
                                    <td>
                                        <?php
                                          if($fetch_appv_det->aprvr_stg=='1')
                                          { 
                                            $status='Commercial Approved';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='2')
                                          {
                                            $status='Commercial Recheck';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='3')
                                          { 
                                            $status='Commercial Rejected';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='4')
                                          { 
                                            $status='Finance Approved';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='5')
                                          {
                                            $status='Finance Recheck';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='6')
                                          { 
                                            $status='Finance Rejected';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='7')
                                          { 
                                            $status='Final Approved';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='8')
                                          {
                                            $status='Final Recheck';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='9')
                                          { 
                                            $status='Final Rejected';
                                          }

                                          echo  '<b>'.$status.'</b>';
                                        ?>
                                    </td>
                                    <td><?php  echo $res_emp_name->fullname; ?></td>
                                    <td><?php  echo date('d-m-Y', strtotime($fetch_appv_det->dt)); ?></td>
                                    <td><?php  echo $fetch_appv_det->msg; ?></td>
                                    <td><?php  echo $fetch_appv_det->bill_type; ?></td>
                                </tr>
                            <?php  
                            } 
                        ?>
                      </tbody>
                    </table>
                </div>
        	<?php
        	}	
            ?>
	    		
</div>
</div>
</div>
</div>
<div>
	<?php if($fetch_client->reject_msg != ''){ ?>
                        <label style="color:red;">Reason for Rejection : </label>
                        <div style="justify-content: center;"><?php echo $fetch_client->reject_msg;?></div>
                        <?php
                      }
                        ?>
                        <?php if($fetch_client->recheck_msg != ''){ ?>
                        <label style="color:red;">Reason for Recheck : </label>
                        <div style="justify-content: center;"><?php echo $fetch_client->recheck_msg;?></div>
                        <?php
                      }
                        ?>
</div>
</body>
</html>
