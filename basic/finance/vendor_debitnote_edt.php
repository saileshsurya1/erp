<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
require_once('function.php'); 

$edt = date('Y-m-d');
$uniq = $_GET['uniq'];
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
}

$result = mysqli_query($con,"select * from debitnote_vendor where uniqid='$uniq'"); 

    while($fetchp=mysqli_fetch_object($result))
	    {
			//`enteredby`, `empcode`, `ddt`, `hed`, `vendnm`, `invno`, `st`, `org`, `pr_id`,
			//`jobordr`, `dtyp`, 
			//`descpp`, `uniqid`, `status`, `created_on`
			
			$idp = $fetchp->id;
			$enteredby = $fetchp->enteredby;
			$empcode = $fetchp->empcode;
			$hed = $fetchp->hed;
			$ddt = $fetchp->ddt;
			$org = $fetchp->org;
			$nm = $fetchp->vendnm;
			$pr_id = $fetchp->pr_id;
			$jobordr = $fetchp->jobordr;
			$st = $fetchp->st;
			$invnos = $fetchp->invno;
			$dtyp = $fetchp->dtyp;
			$descpp = $fetchp->descpp;
			$uniqids = $fetchp->uniqid;
			$did = $fetchp->did;
			
			$proj = getDtls($con,'pname','prj_project','id',$pr_id);
			$sts = getDtls($con,'sname','prj_state','id',$st);
			
			$matt = mysqli_query($con,"SELECT * FROM `prj_joborder_req` WHERE vendor='$nm' AND  proj_id='$pr_id' AND  orgn='$org'");
			while ($rowms = mysqli_fetch_object($matt))
			{ 
			$jon = $rowms->jon;
			}
		}

if(isset($_POST['upratesbmt'])) // Add query
{  

	$created_on = date('Y-m-d H:i:s');                          
	$empid = $_POST['empid'];
	$uniqidsm = $_POST['uniqids'];
	$descpp2 = $_POST['descpp2'];

   $query = mysqli_query($con,"UPDATE `debitnote_vendor` SET approve_by = '$empid', approve_dt='$created_on', descpp2='$descpp2', status='2' where uniqid='$uniqidsm'") or die(mysqli_error($con)); 
	
	
	if ($query) {
		$msg="Approval procedure done .";
	}
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Debit Note : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">		
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	});
	
	
</script>
<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
  </script>

<script>
function loaduPage()
{
	//hed supplier vendor transporter
	
	var hval = document.getElementById('hed').value;
	if(hval == 'supplier')
	{
		$('#loadtbs').load('debitnote_supplier.php').fadeIn('fast');
		
	}
	else if(hval == 'vendor')
	{
		$('#loadtbs').load('debitnote_vendor.php').fadeIn('fast');
	}
	else
	{
		$('#loadtbs').load('debitnote_transporter.php').fadeIn('fast');
	}
	
}
function getNm()
{

	//var hed = document.getElementById('hed').value;
	$('#loadname').load('get_name.php').fadeIn('fast');
}

</script>
<script>

	$(document).ready(function(){
		
		
	$("#submit").click(function(){
		
	
		
		
	var org = $("#org").val();	
	var ddt = $("#ddt").val();	
	var hed = $("#hed").val();	

	
	

	if( org ==''){
	$('#org').css("border","2px solid #ec1313");
	alert("Select Organization ..........");
	$("#org").focus();
	return false;
	}
	
	
	if( ddt ==''){
	$("#ddt").css("border","2px solid #ec1313");
	alert("Enter Date .........");
	$("#ddt").focus();
	return false;
	}
	
	if( hed ==''){
	$("#hed").css("border","2px solid #ec1313");
	alert("Select Head .........");
	$("#hed").focus();
	return false;
	}

	});
	}); 

</script>


      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

		<script>
    </script>
	<script src='https://kit.fontawesome.com/a076d05399.js'></script>



<script>
    $(function () {
        $('#ddt').datetimepicker({format:'YYYY-MM-DD'});
    });
</script>

<style>
          .glyphicon{
            line-height: 0 !important;
          }
        </style>


   </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); ?>
               
			   <?php require_once('../menu.php'); ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><b><u>Vendor debit note :: </u></b></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>

                <div class="row">
				<span style="float:right;">
				 <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>	
				</span><br><br>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
				
              <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            
			<input type="hidden" name="uniqids" id="uniqids" value="<?php echo $uniqids; ?>">
			<input type="hidden" name="empid" id="empid" value="<?php echo $empid; ?>">
                
				   <div class="col-lg-12">  
				   			<div class="col-lg-3">
							 <div class="form-group">
							   <label for="org">Organization</label> 
						       
								<select name="org" id="org" class="form-control" style="pointer-events:none;" readonly >
								<option value="">---Select Org---</option>
								<?php 
								$sqs = mysqli_query($con,"select * from prj_organisation where status='1'") or die(mysqli_error($con));
								while($rsm = mysqli_fetch_array($sqs))
								{
									$idds = $rsm['id'];
									$organisation = $rsm['organisation'];
									?>
									<option value="<?php echo $idds; ?>"<?php if($org == $idds){echo 'selected';}?>><?php echo $organisation; ?></option>
									<?php
								}
								?>
								</select>
								
							 </div>
							</div>
						

			           <div class="col-lg-3">
							 <div class="form-group">
							   <label for="ddt">Date</label>
						       <input type="text" name="ddt" id="ddt" class="form-control" readonly value="<?php echo date('d-m-Y', strtotime($ddt)); ?>">
							 </div>
							</div> 


						    <div class="col-lg-3">
							 <div class="form-group">
							   <label for="enteredby">Entered By</label>
						       <input type="text" name="enteredby" id="enteredby" class="form-control" readonly value="<?php echo $enteredby; ?>">
							 </div>
							</div>
							
			

							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="empcode">Emp Code</label>
						       <input type="text" name="empcode" id="empcode" class="form-control" value="<?php echo $empcode; ?>" readonly>
							 </div>
							</div> 	
							
							<div class="col-lg-3"> 
							<div class="form-group">
							<label for="hed">Head</label>
							<select name="hed" id="hed" class="form-control" style="pointer-events:none;" readonly required>
							
							<option value="">---Select---</option>
						    <option value='vendor' selected>Vendor</option>
							</select>
							</div>
							</div> 
							
							 <div class="col-lg-3">
							 <div class="form-group">
							   <label for="nm">Name</label>
							
						  
								<select name="nm" id="nm" class="form-control" style="pointer-events:none;" readonly>
								<option value="">---Select---</option>
								<?php 

								$sss = mysqli_query($con,"select * from prj_vendor where status='1'") or die(mysqli_error($con));
								while($rs = mysqli_fetch_object($sss))
								{
								$idk = $rs->id;
								$vendor_name = $rs->vendor_name;
								?>
								<option value="<?php echo $idk; ?>"<?php if($idk == $nm){echo 'selected';}?>><?php echo $vendor_name; ?></option>
								<?php 
								}
								?>

								</select>
							   
							 </div>
							</div> 
							

						<div class="col-lg-3">
							 <div class="form-group">
							   <label for="invno">Invoice No</label>
						<input type="text" name="invno" id="invno" class="form-control" value="<?php echo $invnos; ?>" readonly>
	
							 </div>
							</div> 
							
						<div class="col-lg-3">
							 <div class="form-group">
							   <label for="proj">Project Name</label>
						<input type="text" name="proj" id="proj" class="form-control" value="<?php echo $proj; ?>" readonly>
	
							 </div>
							</div> 
							
				<div class="col-lg-3">
					<div class="form-group">
						<label for="jon">Job Order No.</label>
						 <input type="text" name="jon" id="jon" class="form-control" value="<?php echo $jon; ?>" readonly>

							 </div>
							</div> 
							
							
			<div class="col-lg-3">
				 <div class="form-group">
				   <label for="st">State</label>
				   <input type="text" name="st" id="st" class="form-control" value="<?php echo $sts; ?>" readonly>
				</div>
				</div>
							
							
								<!-- <div class="col-lg-3">
							 <div class="form-group">
							   <label for="dtyp">Debit Type</label>
							   <input type="text" name="dtyp" id="dtyp" class="form-control" value="<?php echo $dtyp; ?>" readonly>
							 </div>
							</div> -->				
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="did">Debit Note No.</label>
							   <input type="text" name="did" id="did" class="form-control" value="<?php echo $did; ?>" readonly>
							 </div>
							</div> 

							</div>
							
							<div class="col-lg-12">
						<div class="col-lg-12">
<div class="table-responsive">

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                          <th>Sl. No</th>
                            <th>Subproject</th>
                            <th>BM</th>
							<th>W. Name</th>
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


  $sql = mysqli_query($con,"select * from debitnote_vendor_list where status='1' and uniqid='$uniqids'") or die(mysqli_error($con));
 while($row = mysqli_fetch_object($sql))
 {
	$rcid = $row->id;
	$subproj = $row->subproj;
	$bm = $row->bm;
	$wnm = $row->wnm;
	$qty = $row->qty;
	$unit_price = $row->rt;
	$returns = $row->returns;
	$total_amnt = $row->amnt;
	$igst = $row->igstamnt;
	$cgst = $row->cgstamnt;   
	$sgst = $row->sgstamnt;   
	$gstamnt = $row->gstamnt;   
	$totl = $row->totalamnt;   


$bms = getDtls($con,'sub_bms','prj_sub_bms','id',$bm);

    $totam += $total_amnt;
    $totls += $totl;

?>
                            
<tbody>
  <tr>
	<td><?php echo $i; ?></td>
	<td><?php echo $subproj; ?></td>
	<td><?php echo $bms; ?></td>
	<td><?php echo $wnm; ?></td>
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

</div>
</div>  
						   </div>

			
							<div class="col-lg-12">
							<div class="col-lg-12">
							 <div class="form-group">
							   <label for="descpp">Nerration.</label>
						       <textarea name="descpp" id="descpp" readonly class="form-control" ><?php echo $descpp; ?></textarea>
							 </div>
							 </div>
							 </div>
							 
							 
							<div class="col-lg-12">
							<div class="col-lg-12">
							 <div class="form-group">
							   <label for="descpp">Nerration 2</label>
						       <textarea name="descpp2" id="descpp2" class="form-control" required></textarea>
							 </div>
							 </div>
							 </div>
							
							
				   
					 
					</div>


							<div class="col-lg-12"><br>
        <input type="submit" name="upratesbmt" id="upratesbmt" value="UPDATE" class="btn btn-success mr-2" style="float:right;">
				</div> 
					
				</form>	
					
					
					
					
					
					



				<p style="padding-top:20px;">&nbsp;</p>
							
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

        <script>
        </script>

    </body>
</html>
