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
       

        <title>Supplier debitnote details: Suryam Group</title>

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
                        <h5 class="page-header" style="color: black;"><b><u>Details of supplier debitnote</u> ::</b></h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php 
          $joid=$_GET['uid'];
    			$result = mysqli_query($con,"select * from debitnote_supplier where uniqid='$joid'"); 
				while($fetchp=mysqli_fetch_object($result))
					{
			
						$idd = $fetchp->id;
						$did = $fetchp->did;
						$org = $fetchp->org;
						$ddt = $fetchp->ddt;
						$enterby = $fetchp->enteredby;
						$empcode = $fetchp->empcode;
						$invtype = $fetchp->hed;
						$invno = $fetchp->invno;
						$suplrnm = $fetchp->nm;
						$descpp = $fetchp->descpp;
						$descpp2 = $fetchp->descpp2;
						$approve_by = $fetchp->approve_by;
						$approve_dt = $fetchp->approve_dt;
						$uniqids = $fetchp->uniqid;
						
						$sq = mysqli_query($con,"select * from mstr_emp where id='$approve_by'") or die(mysqli_error($con));
						while($rrs=mysqli_fetch_array($sq))
						{
						$cnnn = $rrs['fullname'];
						}
		
			$orgs = getDtls($con,'organisation','prj_organisation','id',$org);
			$invnos = getDtls($con,'challan_no','fin_inv_proc_supplier','id',$invno);
			$suplrnms = getDtls($con,'supplier_name','prj_supplier','id',$suplrnm);	
					
						
   // $proj_nm = getDtls($con,'pname','prj_project','id',$projnm);
   // $org = getDtls($con,'organisation','prj_organisation','id',$orgn);
   // $st = getDtls($con,'sname','prj_state','id',$state);
   // $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
					}
		  
        ?>         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
    <button onClick='print()' class="btn btn-info btn-xs" style="font-weight: bold;">Print</button>
    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
    </span>   
        <fieldset>
           
                
                              <div class="col-lg-12">
							  
							    <div class="col-lg-12">
                                  <div class="form-group">
                                     
                                       <b><font size="6"><?php echo $suplrnms; ?></font></b>
                                     </div>
                                 </div>
                              </div>
								
								
						 <div class="col-lg-12">
							  
							  <div class="col-lg-6">              
                                    <div class="form-group">
                                        <label for="enterby">Organization: </label>
                                           <?php echo $orgs; ?>
                                    </div>
                                </div>
							  

								<div class="col-lg-6">              
                                    <div class="form-group">
                                        <label for="enterby">Entered By: </label>
                                           <?php echo $enterby; ?>
                                    </div>
                                </div>
								
					
								
								
                                <div class="col-lg-6">
                                  <div class="form-group">
                                      <label for="cdt">Date: </label>
                                        <?php echo date('d-m-Y',strtotime($ddt)); ?>
                                  </div>
                                </div>
                        
						        
                                <div class="col-lg-6">
                                  <div class="form-group">
                                      <label for="invtype">Invoice Type: </label>
                                        <?php echo ucfirst($invtype); ?>
                                  </div>
                                </div>            
                   
                                <div class="col-lg-6">              
                                    <div class="form-group">
                                        <label for="invno">Invoice No. : </label>
                                           <?php echo $invnos; ?>
                                    </div>
                                </div>         

								<div class="col-lg-6">              
                                    <div class="form-group">
                                        <label for="invno">Debit Note No. : </label>
                                           <?php echo $did; ?>
                                    </div>
                                </div>   

								<div class="col-lg-6">              
                                    <div class="form-group">
                                        <label for="invno">Approval By : </label>
                                           <?php echo $cnnn; ?>
                                    </div>
                                </div>	
								
								<div class="col-lg-6">              
                                    <div class="form-group">
                                        <label for="invno">Approval Date : </label>
                                           <?php echo date('d-m-Y', strtotime($approve_dt)); ?>
                                    </div>
                                </div>

                             </div>
                                

                              
        </fieldset><br>
        
        <fieldset>
                    <legend><h5><b>Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                          <th>Sl. No</th>
                            <th>Particullars</th>
                            <th>UOM</th>
							<th>HSN</th>
                            <th>Qty</th>
                            <th>Rate</th>
                            <th>Returns</th>
                            <th>Amount</th>
                            <th>IGST</th>
                            <th>CGST</th>
                            <th>SGST</th>
                            <th>Total GST</th>
                            <th>Total Value</th>
                        </tr>
                      </thead>

<?php 
  $i = 1;
  $gsttot = 0;
  $totam = 0;
  $totls = 0;
  $bmname = "";


  $sql = mysqli_query($con,"select * from debitnote_supplier_list where status='1' and uniqid='$uniqids' and qty > '0'") or die(mysqli_error($con));
 while($row = mysqli_fetch_object($sql))
 {
	$rcid = $row->id;
	$Particullars = $row->Particullars;
	$uom = $row->uom;
	$hsn = $row->hsn;
	$qty = $row->qty;
	$unit_price = $row->rt;
	$returns = $row->returns;
	$total_amnt = $row->amnt;
	$igst = $row->igstamnt;
	$cgst = $row->cgstamnt;   
	$sgst = $row->sgstamnt;   
	$gstamnt = $row->gstamnt;   
	$totl = $row->totalamnt;   


    $totam += $total_amnt;
    $totls += $totl;

?>
                            
<tbody>
  <tr>
	<td><?php echo $i; ?></td>
	<td><?php echo $Particullars; ?></td>
	<td><?php echo $uom; ?></td>
	<td><?php echo $hsn; ?></td>
	<td><?php echo $qty; ?></td>
	<td><?php echo $unit_price; ?></td>
	<td><?php echo $returns; ?></td>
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

<td style="text-align:left;" colspan="7"><b>Total Amount :- </b></td>
<td style="text-align:left;" colspan="6"><?php echo number_format($totam, 2); ?></td>
</tr>

<tr>

<td style="text-align:left;" colspan="12"><b>Grand Total :- </b></td>
<td style="text-align:left;" colspan=""><?php echo number_format($totls, 2); ?></td>
</tr>



<!-- <tr>
<td></td>
<td style="text-align:center;"><b>Amount in words</b></td>
<td style="text-align:right;" colspan="10"><?php echo AmountInWords($totval); ?></td>
</tr> -->

</table>


<div class="col-lg-12">              
<div class="form-group">
<label for="joborder">Narration by very first user : </label>
<?php echo $descpp; ?>
</div>
</div>

<div class="col-lg-12">              
<div class="form-group">
<label for="joborder">Message by senior authority : </label>
<?php echo $descpp2; ?>
</div>
</div>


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
