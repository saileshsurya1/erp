<?php 
require_once('../auth.php');
require_once('../config.php');
require_once('function.php');


if(isset($_GET['idd']))
{
	$joid=$_GET['idd'];
}

 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Supplier Show: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<style>
  #disp th{
    text-align: center;
  }
</style>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
         <div class="row">
                    <div class="col-lg-12">
                        <h5 class="page-header" style="color: black;"><b>Supplier Credit Details</b></h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php 
        
   
		
		$result = mysqli_query($con,"SELECT * FROM `fin_inv_proc_supplier` WHERE `id`='$joid'");  
		$rcount = mysqli_num_rows($result);
		if($rcount < 0)
		{
				
		}
		if($rcount > 0)
		{
				while($fet=mysqli_fetch_object($result))
		{
					
		$idp = $fet->id;
		$org_id = $fet->org_id;
		$invno = $fet->challan_no;
		$userdt = $fet->created_on;
		$suplr_id = $fet->suplr_id;
		$challan_dt = $fet->challan_dt;
		$dispatch_dt = $fet->dispatch_dt;
		$is_tcs = $fet->is_tcs;
		$subtypes = $fet->subtypes;
		$tcstot = $fet->tcstot;
		
		$status = $fet->status;
		$descp_commer = $fet->descp_for_commercial;
		$descp_finance = $fet->descp_for_finance;
		$modify_dt_commer = $fet->descp_commer_dt;
		$modify_dt_financ = $fet->descp_finance_dt;
		
		 $supplier_name = "";
		$results = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'"); 
		while($fets=mysqli_fetch_object($results))
		{
		$supplier_name = $fets->supplier_name;
		}
		
		$orgs = "";
		$ors = mysqli_query($con,"SELECT * FROM prj_organisation WHERE id = '$org_id' AND status='1'"); 
		while($fr=mysqli_fetch_object($ors))
		{
		$orgs = $fr->organisation;
		}

        //$vendornm = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
		
		}
		  
        ?>         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
    </span>   
        <fieldset>
                    <legend>
                      <h5>
					  <div class="form-group" style="text-align:left;margin-bottom:7px;">
                        <font size="4"><b><?php echo $orgs;?></b></font>
						</div>
                      </h5><br>
                    </legend>
                
                              
							  
							    <div class="col-lg-12">
                                  <div class="form-group" style="text-align:left;margin-bottom:30px;">
                                      
                                        <font size="6"><b><?php echo $supplier_name; ?></b></font>
                                  </div>
                                </div>
								
								<div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="invtype">Invoice Type: </label>
                                        <?php echo "Supplier"; ?>
                                  </div>
                                </div> 
								
							 <div class="col-lg-4">              
                                  <div class="form-group">
                                      <label for="invno">Invoice No. : </label>
                                        <?php echo $invno; ?>
                                    </div>
                                </div>
								
							
								
								    <div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="cdt">Invoice Date: </label>
                                        <?php echo date('d-m-Y',strtotime($challan_dt)); ?>
                                  </div>
                                </div>
								
								    <div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="cdt">Initial Date: </label>
                                        <?php echo date('d-m-Y',strtotime($dispatch_dt)); ?>
                                  </div>
                                </div>
								
								
								 <div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="joborder">Commercial Date: </label>
                                           <?php echo date('d-m-Y',strtotime($modify_dt_commer)); ?>
                                    </div>
                                </div>

							
								
						
								
									 <div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="joborder">Finance Date: </label>
                                           <?php echo date('d-m-Y',strtotime($modify_dt_financ)); ?>
                                    </div>
                                </div>
               
             
        </fieldset>
		
		<br>
        
        <fieldset>
                    <legend><h5><b>Voucher Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
						

                            <th>Sl</th>
                            <th>Description</th>
                            <th>HSN</th>
							<th>UOM</th>
                            <th>QTY Billed</th>
                            <th>QTY Actual</th>
                            <th>Rate</th>
                            <th>Amount</th>
                            <th>IGST (%)</th>
							<th>CGST (%)</th>
							<th>SGST (%)</th>
							<th>GST Amount</th>
							<th>Total</th>
                        </tr>
                      </thead>

<?php 
  $i = 1;
  $gsttot = 0;
  $totam = 0;
  $totls = 0;
  $igst = 0;
  $cgst = 0;
  $sgst = 0;
  $qbilled_val = 0;
  $qbilled_vals = 0;
  $qactual_val = 0;
  $qactual_vals = 0;
  $qbilled_gst = 0;
  $qbilled_gsts = 0;
  $qactual_gsts = 0;


  $sql = mysqli_query($con,"select * from fin_inv_proc_meterial where status='1' and inv_supplier_id='$idp' and qty_billed >'0'") or die(mysqli_error($con));
 while($row = mysqli_fetch_object($sql))
 {
	$rcid = $row->id;
	$descp = $row->descp;
	$hsn = $row->hsn;
	$uom = $row->uom;
	$qty_billed = $row->qty_billed;
	$qty_actual = $row->qty_actual;
	$rate = $row->rate;
	$total = $row->total;
	$igst = $row->igst;
	$cgst = $row->cgst;   
	$sgst = $row->sgst;
	$igstamnt = $row->igstamnt;
	$cgstamnt = $row->cgstamnt;   
	$sgstamnt = $row->sgstamnt;   
	//$gstamnt = $row->gstamnt;   
	$gstamntw = $row->gstamnt;   
	$totl = $row->totl;   


    $totam += $total;
    $totls += $totl;
	$gstamnt = $igstamnt + $cgstamnt + $sgstamnt;
	$gst_rate = $igst + $cgst + $sgst;
	
	
	$qbilled_val = $qty_billed * $rate;
	$qbilled_vals = $qbilled_vals + $qbilled_val;
	
	$qactual_val = $qty_actual * $rate;
	$qactual_vals = $qactual_vals + $qactual_val;
	
	$qbilled_gst = round(($total * $gst_rate)/100 , 2);
	$qbilled_gsts = $qbilled_gsts + $qbilled_gst;
	
	$qactual_gsts = $qactual_gsts + $gstamnt;
	

?>
                            
<tbody>
  <tr>
	<td><?php echo $i; ?></td>
	<td><?php echo $descp; ?></td>
	<td><?php echo $hsn; ?></td>
	<td><?php echo $uom; ?></td>
	<td><?php echo $qty_billed; ?></td>
	<td><?php echo $qty_actual; ?></td>
	<td><?php echo $rate; ?></td>
	<td><?php echo $total; ?></td>
	<td><?php echo $igst; ?></td>
	<td><?php echo $cgst; ?></td>
	<td><?php echo $sgst; ?></td>
	<td><?php echo $gstamnt; ?></td>
	<td><?php echo $totl; ?></td>

  </tr>
</tbody>

	<?php
	  $i++; 
	  }
	  ?>
<tr>

<td style="text-align:right;" colspan="7"><b>Total Amount :- </b></td>
<td style="text-align:left;" colspan="1"><?php echo number_format($totam, 2); ?></td>

<td style="text-align:right;" colspan="3"><b>Grand Total & GST Total :- </b></td>
<td style="text-align:left;" colspan="1"><?php echo number_format($gstamntw, 2); ?></td>


<td style="text-align:left;" colspan=""><?php echo number_format($totls, 2); ?></td>
</tr>



<!-- <tr>
<td></td>
<td style="text-align:center;"><b>Amount in words</b></td>
<td style="text-align:right;" colspan="10"><?php echo AmountInWords($totval); ?></td>
</tr> -->

</table>

		<table width="100%" class="table table-bordered" border="1">	  	   
			<tr> 
		    <td>
			<div class="row">

			<div class="form-group">
			
			
			
			
			<div class="col-sm-2">
			<div class="input-group">
			<b>Is TCS Applicable :</b>
			</div>
			</div>
			
			
			<div class="col-sm-2" style="text-align:left;">
			<div class="input-group">
			<b><?php if($is_tcs == '1'){echo 'Yes';}else{echo 'No';}?></b>
			</div>
			</div>
			
			<div class="col-sm-8">
			<div class="input-group">
			</div>
			</div>
			

			
			</div>  
			
			</div>
		
			
			</td>
			</tr>	   
			</table>
			
			           <?php 
			
			if($is_tcs == '1')
			{
			?>
			<table width="100%" id="tcstable" class="table table-bordered" border="1" style="pointer-events:none;">	   
			<tr> 
			<td width="30%" style="text-align:center">
		    <b>
			<?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1' and id='$subtypes'"); 
			while ($fthbms = mysqli_fetch_object($getbmsqr)) 
			{ 
			echo $fthbms->subtypenm;
			} 
			?> 
		    </b>
			
			</td>  
			
			
		
			

			<td width="30%" style="text-align:center"> 
			 <b>TCS Percentage : 0.075 </b>
			</td>
			
			
			
			<td width="30%" style="text-align:center"> 
			 <b>TCS Value : <?php echo $tcstot; ?> </b>
			</td>
			</tr>
			
			</table>
			<?php
			}
			
			?>
			
</fieldset><br><br>
<?php

	$sqz = mysqli_query($con,"select * from fin_inv_proc_supplier_tcs where status='1' and sup_id='$idp'") or die(mysqli_error($con));
	while($rz = mysqli_fetch_object($sqz))
	{
	
		
	$billed_val = $rz->billed_val;
	$billed_gst = $rz->billed_gst;
	$billed_tcs = $rz->billed_tcs;
	$billed_tot = $rz->billed_tot;
	$actl_val = $rz->actl_val;
	$actl_gst = $rz->actl_gst;
	$actl_tcs = $rz->actl_tcs;
	$actl_tot = $rz->actl_tot;
	$diff_val = $rz->diff_val;
	$diff_gst = $rz->diff_gst;
	$diff_tcs = $rz->diff_tcs;
	$diff_tot = $rz->diff_tot;
	}
	
?>
	  	
		<div class="col-lg-12">
          <div class="form-group">
           <table width="100%" class="table table-bordered " border="1">
			<tr style="background-color:#A5918C;">
			<th width="20%" style="text-align:center;"></th>
			<th width="20%" style="text-align:center;">Value</th>
			<th width="20%" style="text-align:center;">GST</th>
			<?php
			if($is_tcs == '1')
			{
				?>
				<th width="20%" style="text-align:center;">TCS</th>
				<?php
			}
			?>
			
			<th width="20%" style="text-align:center;">Total</th>
			</tr>
			
			<tr>
			<td style="text-align:center;"><b>Billed</b></td>
			<td style="text-align:center;"><?php echo number_format($billed_val, 2); ?></td>
			<td style="text-align:center;"><?php echo number_format($billed_gst, 2); ?></td>
			<?php
			if($is_tcs == '1')
			{
				?>
				<td style="text-align:center;"><?php echo number_format($billed_tcs, 2); ?></td>
				<?php
			}
			?>
			
			<td style="text-align:center;"><?php echo number_format($billed_tot, 2); ?></td>
			
			</tr>
			
			<tr>
			<td style="text-align:center;"><b>Actual</b></td>
			<td style="text-align:center;"><?php echo number_format($actl_val, 2); ?></td>
			<td style="text-align:center;"><?php echo number_format($actl_gst, 2); ?></td>
			<?php
			if($is_tcs == '1')
			{
				?>
				<td style="text-align:center;"><?php echo number_format($actl_tcs, 2); ?></td>
				<?php
			}
			?>
			<td style="text-align:center;"><?php echo number_format($actl_tot, 2); ?></td>
			</tr>	
			
			<tr>
			<td style="text-align:center;"><b>Difference</b></td>
			<td style="text-align:center;"><?php echo number_format($diff_val, 2); ?></td>
			<td style="text-align:center;"><?php echo number_format($diff_gst, 2); ?></td>
			<?php
			if($is_tcs == '1')
			{
				?>
				<td style="text-align:center;"><?php echo number_format($diff_tcs, 2); ?></td>
				<?php
			}
			?>
			
			<td style="text-align:center;"><?php echo number_format($diff_tot, 2); ?></td>
			</tr>
			
			</table>
           </div>
         </div>
		 
					<div class="col-lg-12">              
					<div class="form-group">
					<label for="joborder">Narration: </label>
					
					</div>
					</div>



								
								
                            
								    <div class="col-lg-12">              
                                    <div class="form-group">
                                        <label for="joborder">Commercial : </label>
                                           <?php echo $descp_commer; ?>
                                    </div>
                                </div>
								

									    <div class="col-lg-12">              
                                    <div class="form-group">
                                        <label for="joborder">Finance : </label>
                                           <?php echo $descp_finance; ?>
                                    </div>
                                 </div>
								
							
								
				
              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
	 <?php
		}
		else
		{
			?>
			
			<div class="row">
			
			<span style="float:right;">
			<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
			</span>   
	
	
			<div class="form-group">
			<div class="col-sm-12">
			<div class="input-group">
			<b><font color="red" size="2">Not available .............</font></b>
			</div>
			</div>
			</div>
			</div>
			
			<?php
			  
		}
        ?>
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
