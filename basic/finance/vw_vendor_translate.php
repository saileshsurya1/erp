<?php 
require_once('../auth.php');
require_once('../config.php');
require_once('function.php');

 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Vendor Show: Suryam Group</title>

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
                        <h5 class="page-header" style="color: brown;">Vendor Statement</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php 
        $joid=$_GET['vl'];
        
		
		$result = mysqli_query($con,"SELECT * FROM `fin_voucher` WHERE `id`='$joid' AND `status`='3'");  
		while($fet=mysqli_fetch_object($result))
		{
					
		$idp = $fet->id;
		$cdt = $fet->cdt;
		
		//$invtype = $fet->invtype;
		$invno = $fet->invno;
		$userdt = $fet->userdt;
		$vendornm = $fet->vendornm;
		$doc_path = $fet->doc_path;
	     $uniqid = $fet->uniqid;
		
		$stat = $fet->status;
		$descp_commer = $fet->descp_commer;
		$descp_finance = $fet->descp_finance;
		$modify_dt_commer = $fet->modify_dt_commer;
		$modify_by_finance = $fet->modify_by_finance;
		$modify_dt_financ = $fet->modify_dt_financ;

        $vendornm = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
		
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
                        <b> Vendor Statement View :-</b>
                      </h5><br>
                    </legend>
                
                              <div class="col-lg-12">
							  
							   <div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="vndr">Vendor Name: </label>
                                        <?php echo $vendornm; ?>
                                  </div>
                                </div>
								
							 <div class="col-lg-4">              
                                  <div class="form-group">
                                      <label for="invno">Challan No. : </label>
                                        <?php echo $invno; ?>
                                    </div>
                                </div>
								
							<div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="invtype">Invoice Type: </label>
                                        <?php echo "Vendor"; ?>
                                  </div>
                                </div> 
								
								    <div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="cdt">Invoice Date: </label>
                                        <?php echo date('d-m-Y',strtotime($cdt)); ?>
                                  </div>
                                </div>
								
								    <div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="cdt">Initial: </label>
                                        <?php echo date('d-m-Y',strtotime($userdt)); ?>
                                  </div>
                                </div>
								
							   <?php 
								if($stat == '2')
								{
								?>
                            
								    <div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="joborder">Commercial Description: </label>
                                           <?php echo $descp_commer; ?>
                                    </div>
                                </div>
								
									    <div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="joborder">Commercial Date: </label>
                                           <?php echo date('d-m-Y',strtotime($modify_dt_commer)); ?>
                                    </div>
                                </div>
								
								<?php 
								}
								if($stat == '3')
								{
								?>
								
							  <div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="joborder">Commercial Description: </label>
                                           <?php echo $descp_commer; ?>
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
                                        <label for="joborder">Finance Description: </label>
                                           <?php echo $descp_finance; ?>
                                    </div>
                                 </div>
								
								 <div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="joborder">Finance Date: </label>
                                           <?php echo date('d-m-Y',strtotime($modify_dt_financ)); ?>
                                    </div>
                                </div>
								
								<?php 
								}
								?>
								
						   <div class="col-lg-12" style="text-align:left;">              
                            <div class="form-group">
                             <label for="joborder">View Attached File :</label>
							   <?php 
						if(file_exists($doc_path))
						{
							?>
							 		 <a href="<?php echo $doc_path; ?>" download><img src="<?php echo $doc_path; ?>" width="100" height="100"></a>
							 <?php
						}
						else
						{
							 ?>
					        <img src="voucher_upload/no_avail.png" width="70" height="70"><b>No Image Available</b>
							 <?php
							
						}
										?>
                                          
                                    </div>
                                </div>
								
                             </div>
             
        </fieldset>
		
		<br>
        
        <fieldset>
                    <legend><h5><b>Voucher Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                          <th>Sl. No</th>
                            <th>Sub Project</th>
                            <th>B.M.</th>
							<th>Work Name</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total Amount</th>
                            <th>IGST (%)</th>
                            <th>CGST (%)</th>
                            <th>SGST (%)</th>
                            <th>GST Total</th>
                            <th>Total Value</th>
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

  $sql = mysqli_query($con,"select * from fin_voucher_details where status='1' and voucher_uniqid='$uniqid'") or die(mysqli_error($con));
 while($row = mysqli_fetch_object($sql))
 {
	$rcid = $row->id;
	$sub_proj_id = $row->subproj;
	$bm = $row->bm;
	$work_descp = $row->wnm;
	$qty = $row->qty;
	$unit_price = $row->rt;
	$total_amnt = $row->amnt;
	$igst = $row->igst;
	$cgst = $row->cgst;   
	$sgst = $row->sgst;   
	$totl = $row->totl;   


    $totam += $total_amnt;
    $totls += $totl;
	$gstamnt = $igst + $cgst + $sgst;
/*	$gsttot += $gst_val;
	
	$unittot += $unit_price;
	$totval += $tot_val; 
	
    $cgst = ($gsttot/2);
	$sgst = ($gsttot/2);  */	
	
   $subprojnm = getDtls($con,'spname','prj_subproject','id',$sub_proj_id);

?>
                            
<tbody>
  <tr>
	<td><?php echo $i; ?></td>
	<td><?php echo $subprojnm; ?></td>
	<td><?php echo $bm; ?></td>
	<td><?php echo $work_descp; ?></td>
	<td><?php echo $qty; ?></td>
	<td><?php echo $unit_price; ?></td>
	<td><?php echo $total_amnt; ?></td>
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

<td style="text-align:left;" colspan="6"><b>Total Amount :- </b></td>
<td style="text-align:left;" colspan="6"><?php echo number_format($totam, 2); ?></td>
</tr>

<tr>

<td style="text-align:left;" colspan="11"><b>Grand Total :- </b></td>
<td style="text-align:left;" colspan=""><?php echo number_format($totls, 2); ?></td>
</tr>



<!-- <tr>
<td></td>
<td style="text-align:center;"><b>Amount in words</b></td>
<td style="text-align:right;" colspan="10"><?php echo AmountInWords($totval); ?></td>
</tr> -->

</table>
</fieldset><br><br>
              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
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
