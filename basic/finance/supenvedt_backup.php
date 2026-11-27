<?php 
require_once('../auth.php'); 
require_once('../config.php'); 

$supinvid = $_GET['id'];



	$res = mysqli_query($con,"select * from prj_mrn where id='$supinvid'") or die(mysqli_error($con));
	while($fetch=mysqli_fetch_object($res))
	{
	$ids = $fetch->id;
	$suplr_name_id = $fetch->suplr_name_id;
	$inv_no = $fetch->inv_no;

	$resu = mysqli_query($con,"select * from prj_supplier where id='$suplr_name_id'") or die(mysqli_error($con));
	while($fetchu=mysqli_fetch_object($resu))
	{
	$supplier_name = $fetchu->supplier_name;
	}

	$resul = mysqli_query($con,"select * from prj_dispatch where inv_no='$inv_no'") or die(mysqli_error($con));
	while($fetchul=mysqli_fetch_object($resul))
	{
	$invc_dte = $fetchul->invc_dte;
	$dispatch_date = $fetchul->dispatch_date;
	$unique_id = $fetchul->unique_id;
	}
	}
	
	

	$pos_no = "";
	$result = mysqli_query($con,"SELECT DISTINCT y.`po_no` FROM `prj_dispatch` x,`prj_dispatch_initial_po_material` y WHERE x.`inv_no` = '$inv_no' AND x.`unique_id`=y.`unique_id`"); 
	while($fet=mysqli_fetch_object($result))
	{
	$pos_no = $fet->po_no;
	}
	
	
	
	
	
					
					

  if(isset($_POST['save'])) // Add query
  { 
    //$accnm = mysqli_real_escape_string($con, $_POST['accnm']);
    //$bnkname = mysqli_real_escape_string($con, $_POST['bnkname']);
	
// challan_no	po_no	challan_dt	transit_ref_no	dispatch_dt	descp_for_commercial	descp_for_finance	
	
    $challan_no = $_POST['invno'];
    $suplr_id = $_POST['suplr_id'];
    $po_no = $_POST['ponm'];
    $challan_dt = $_POST['invdt'];
    $transit_ref_no = $_POST['trnsrefno'];
    $dispatch_dt = $_POST['dispdt'];
    $descp_for_commercial = $_POST['descp'];
    $descp_for_finance = $_POST['descp1'];
    $empid = $_SESSION['ERP_SESS_ID'];

    $challan_dt = date('Y-m-d',strtotime($challan_dt));
    $dispatch_dt =date('Y-m-d',strtotime($dispatch_dt));
    $created_on = date('Y-m-d H:i:s');

    $insqry = mysqli_query($con, "INSERT INTO `fin_inv_proc_supplier` (`challan_no`, `suplr_id`, `po_no`, `challan_dt`, `transit_ref_no`, `dispatch_dt`, `descp_for_commercial`, `descp_for_finance`, `created_by`, `created_on`,`status`) VALUES ('$challan_no', '$suplr_id', '$po_no', '$challan_dt', '$transit_ref_no', '$dispatch_dt', '$descp_for_commercial', '$descp_for_finance', '$empid', '$created_on', '1')");
	
	$lastid = mysqli_insert_id($con);
	
	// material_name hsn_code trnst_uom trnst_ordr_qty trnst_dip_qty rate tot
    $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name`,y.`hsn_code` FROM `prj_dispatch_material` x,`prj_material` y WHERE x.`trnst_matid`=y.`id` AND x.`unique_id`='$unique_id'");
	  $counts = mysqli_num_rows($sql_fetchs);
	  $j = 1;
	    while ($fetchs = mysqli_fetch_object($sql_fetchs)) 
		{
		
		    $material_name = $fetchs->material_name; 
		    $hsn_code = $fetchs->hsn_code;
			$trnst_uom = $fetchs->trnst_uom; 
			$trnst_ordr_qty = $fetchs->trnst_ordr_qty; 
			//$rate = $fetchs->rate; 
			$rate = $_POST['rate'.$j.''];
			$totw = $_POST['tot'.$j.''];
				 
				 
				 // inv_supplier_id	descp	hsn	uom	qty_billed	qty_actual	rate	total	status
				 
$insqry1 = mysqli_query($con, "INSERT INTO `fin_inv_proc_meterial` (`inv_supplier_id`, `descp`, `hsn`, 
`uom`, `qty_billed`, `qty_actual`, `rate`, `total`, `created_by`, 
`created_on`,`status`) VALUES ('$lastid', '$material_name', '$hsn_code', '$trnst_uom', '$trnst_ordr_qty', 
'$rate', '$totw', '$empid', '$created_on', '1')");			  
	   
	    $j++;
	     }
	
	
	
	

    if ($insqry) {
      $msg = "<p style='color:#1578a5;'><strong>Added Successfully</strong></p>";
    }
  }
?>

<?php 
 /* if(isset($_POST['upbankaccsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $accnm = mysqli_real_escape_string($con, $_POST['accnm']);
	
    // $bnkname = mysqli_real_escape_string($con, $_POST['bnkname']);
    // $accntnum = mysqli_real_escape_string($con, $_POST['accntnum']);
    // $accamount = mysqli_real_escape_string($con, $_POST['accamount']);
	
    $accdesc = mysqli_real_escape_string($con, $_POST['accdesc']);

    $up = mysqli_query($con, "UPDATE `fin_bankaccount` SET `accnm`='$accnm', `accdesc`='$accdesc' WHERE `id`=".$id);

    if ($up) {
      $msg = "Details Updated Successfully";
    }
  } */
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id`
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_bankaccount` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>Invoice Details : Suryam Group</title>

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
    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->
		
		<link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
  <script>
    $(document).ready(function() { 
      startclock ();
    })
  </script>


<script>
// Form Validation
$(document).ready(function(){
	
  $("#bankaccsbmt").click(function(){
    
    var accnm = $("#accnm").val();
    var bnkname = $("#bnkname").val();
    // var accntnum = $("#accntnum").val();
    var accamount = $("#accamount").val();

    // Checking for Blank Fields
    var numbers = /^[0-9]+\.?[0-9]*$/;

    if (accnm == '') {
      $('#accnm').css("border","2px solid #ec1313");
      alert("Mention The Account Name");
      $('#accnm').focus();
      return false;
    }

    else if (accamount == '') {
      $('#accnm, #bnkname').css("border","1px solid #D3D3D3");

      $('#accamount').css("border","2px solid #ec1313");
      alert("Mention The Total Balance In Your Account");
      $('#accamount').focus();
      return false;
    }

    else if(!accamount.match(numbers)){
      $('#accamount').css("border","2px solid #ec1313");
      alert("Provide Amount In Numbers or Decimals");
      $('#accamount').focus();
      return false;
    }

    else {
    	return true;
    }
  });
});

</script>
<script>  //descp , hsn , uom , qtybilled , qtyactual , rate , igst , cgst , sgst , gst , totall
    $(document).ready(function(){
        $("#add").click(function(){
            var descp = $("#descp").val();
            var hsn = $("#hsn").val();
            var uom = $("#uom").val();
            var qtybilled = $("#qtybilled").val();
            var qtyactual = $("#qtyactual").val();
            var rate = $("#rate").val();
            var igst = $("#igst").val();
            var cgst = $("#cgst").val();
            var sgst = $("#sgst").val();
            var gst = $("#gst").val();
            var totall = $("#totall").val();

            var markup = "<tr><td>" + 1 + "</td><td><input type='text' name='descp[]' id='descp' class='form-control'></td><td><input type='text' name='hsn[]' id='hsn' class='form-control'></td><td><input type='text' name='uom[]' id='uom' class='form-control'></td><td><input type='text' name='qtybilled[]' id='qtybilled' class='form-control'></td><td><input type='text' name='qtyactual[]' id='qtyactual' class='form-control'></td><td><input type='text' name='rate[]' id='rate' class='form-control'></td><td><input type='text' name='totall[]' id='totall' class='form-control'></td><td><input type='button' name='deletes' id='deletes' class='btn btn-danger' value='Del'></td></tr>";
            $('#myTable > tbody:last-child').append(markup);
        });
		
			$("#myTable").on("click", "#deletes", function() {
			   $(this).closest("tr").remove();
			});
		
	});
</script>
<script>
function getTot(id) 
{
		var rate = document.getElementById('rate'+id).value;
		var qtactul = document.getElementById('qtactul'+id).value;
		var countsg = document.getElementById('countsg').value;
	
		
		 var totss = parseInt(rate) * parseInt(qtactul);
		 document.getElementById('tot'+id).value = totss;
		
		var tt  = 0;
        var tt = parseFloat(tt)+parseFloat(totss);		
      document.getElementById('totm').value += tt;
	    
	    

	
	
}
</script>


<script>
  $(function () {
    $('#invdt').datetimepicker({
      format:'DD-MM-YYYY',
    });
  });
  
    $(function () {
    $('#dispdt').datetimepicker({
      format:'DD-MM-YYYY',
    });
  });
</script>


    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

			  <?php require_once('../header.php'); // include Header Portion ?>

			  <?php require_once('../menu.php'); // include Menu Portion ?>
              
        </nav>

        <div id="page-wrapper">
				  <div class="row">
            <div class="col-lg-12">
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Invoice Details</h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>
			   
          <!-- /.row -->
          <div class="row" style="margin: auto;">
		  <div class="col-lg-12">
          <!-- Body Starts Here -->
  				  <span style="float:right;">
              <button onClick='javascript:location.href="mngsplrinvproc.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
  				  </span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				
          <fieldset>
            <legend><h5><b style="color: #0e6b6b;">Details:</b></h5></legend>
          <?php if (!isset($_GET['id'])) { ?>
            <h6><span style="color: #e80000;"><strong>* Please Enter The Details Carefully As Bank Details & Amount Can Not Be Modified Later.</strong></span></h6>
          <?php } ?>
                  
                  <form name="form" method="post" class="forms-sample">
            <div class="row" style="margin-top: 20px;">
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="invno">Challan No.</label>
                  <input type="text" class="form-control" name="invno" id="invno" placeholder="Challan No......." autocomplete="off" value="<?php echo $inv_no; ?>">
                </div>
              </div>
			  
			      <div class="col-lg-3">
                <div class="form-group">
                  <label for="suplnm">Supplier Name</label>
				  <input type="hidden" name="suplr_id" id="suplr_id" value="<?php echo $suplr_name_id; ?>">
                  <input type="text" class="form-control" name="suplnm" id="suplnm" readonly autocomplete="off" value="<?php echo $supplier_name; ?>">
                </div>
              </div>
			  
			      <div class="col-lg-3">
                <div class="form-group">
                  <label for="ponm">P.O No.</label>
                  <input type="text" class="form-control" name="ponm" id="ponm" placeholder="P.O No. ......." autocomplete="off" value="<?php echo $pos_no; ?>">
                </div>
              </div>
			  
			      <div class="col-lg-3">
                <div class="form-group">
                  <label for="invdt">Challan Date</label>
                  <input type="text" class="form-control" name="invdt" id="invdt" placeholder="DD/MM/YYYY" autocomplete="off" value="<?php echo date('d-m-Y', strtotime($invc_dte)); ?>">
                </div>
              </div>
			  
			      <div class="col-lg-3">
                <div class="form-group">
                  <label for="trnsrefno">Transit Reference No.</label>
                  <input type="text" class="form-control" name="trnsrefno" id="trnsrefno" placeholder="Transit reference no." autocomplete="off" value="">
                </div>
              </div>
			  
			      <div class="col-lg-3">
                <div class="form-group">
                  <label for="dispdt">Date</label>
                  <input type="text" class="form-control" name="dispdt" id="dispdt" placeholder="DD/MM/YYYY" autocomplete="off" value="<?php echo date('d-m-Y', strtotime($dispatch_date)); ?>">
                </div>
              </div>
			  
			  
			  
		  	 

			  <div class="col-lg-12">
                <div class="form-group">
                  <label for="dispdt">Description From Commercial</label>
        <textarea name="descp" id="descp" rows="2" class="form-control" style="resize: none;"></textarea>
                </div>
              </div>
			  
			  	  	      <div class="col-lg-12">
                <div class="form-group">
                  <label for="dispdt">Description From Finance</label>
        <textarea name="descp1" id="descp1" rows="2" class="form-control" style="resize: none;"></textarea>
                </div>
              </div>

            </div>

          </fieldset>
        
				<!-- <p style="padding-top:20px;">&nbsp;</p> -->
							
				<!-- //Body Ends Here -->    	
        </div>
        </div>
        <!-- /.row -->
		
		
		
		
		  <div class="row" style="margin: auto;">
		   <div class="col-lg-12">
		  
		  <table id="myTable" class="table table-striped table-bordered" width="100%">
		   <thead>
		  <tr>
		  <th style="text-align:center;">SL No.</th>
		  <th style="text-align:center;">Description</th>
		  <th style="text-align:center;">HSN Code</th>
		  <th style="text-align:center;">UOM</th>
		  <th style="text-align:center;">QTY Billed</th>
		  <th style="text-align:center;">QTY Actual</th>
		  <th style="text-align:center;">Rate</th>
		  <!--<th style="text-align:center;">IGST</th>
		  <th style="text-align:center;">CGST</th>
		  <th style="text-align:center;">SGST</th>
		  <th style="text-align:center;">GST</th>-->
		  <th style="text-align:center;">Total</th>
		  <th style="text-align:center;">Action</th>

		  </tr>
		 </thead>
		 <tbody>

		  <?php
	   $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name`,y.`hsn_code` FROM `prj_dispatch_material` x,`prj_material` y WHERE x.`trnst_matid`=y.`id` AND x.`unique_id`='$unique_id'");
	    $i = 0;
		$counts = mysqli_num_rows($sql_fetchs);
	   while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
		    $i++; 
		  ?>
		  
		  <tr>
		   <td><?php echo $i; ?></td>
		   <td><?php echo $fetchs->material_name; ?></td>
		   <td><?php echo $fetchs->hsn_code; ?></td>
			<td><?php echo $fetchs->trnst_uom; ?></td>
			<td><?php echo $fetchs->trnst_ordr_qty; ?></td>
			<td><?php echo $fetchs->trnst_dip_qty; ?></td>  
			<td style="text-align:center;">
            <div class="input-group">			
			<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
<?php /*<input type="hidden" name="qtactul" id="qtactul<?php echo $i; ?>" value="<?php echo $fetchs->trnst_ordr_qty; ?>" > */?>	
<input type="hidden" name="material_name<?php echo $i; ?>" id="material_name<?php echo $i; ?>" value="<?php echo $fetchs->material_name; ?>" >
<input type="hidden" name="hsn_code<?php echo $i; ?>" id="hsn_code<?php echo $i; ?>" value="<?php echo $fetchs->hsn_code; ?>" >
<input type="hidden" name="trnst_uom<?php echo $i; ?>" id="trnst_uom<?php echo $i; ?>" value="<?php echo $fetchs->trnst_uom; ?>" >
<input type="hidden" name="trnst_ordr_qty<?php echo $i; ?>" id="trnst_ordr_qty<?php echo $i; ?>" value="<?php echo $fetchs->trnst_ordr_qty; ?>" >
<input type="hidden" name="trnst_dip_qty<?php echo $i; ?>" id="trnst_dip_qty<?php echo $i; ?>" value="<?php echo $fetchs->trnst_dip_qty; ?>" >
<input type="text" name="rate" id="rate<?php echo $i; ?>" class="form-control" onkeyup="getTot(<?php echo $i; ?>)">
<input type="hidden" name="countsg" id="countsg" value="<?php echo $counts; ?>">
			
			</div>
			</td> 

			<td style="text-align:center;">
			<input type="text" name="tot<?php echo $i; ?>" id="tot<?php echo $i; ?>" class="form-control" readonly>
			</td>
           <td></td>
		  
		  </tr>  
 
		 <?php
		 
		  }
		  ?> 

		 </tbody>	
 
		  <tr>
<td><?php echo $i; ?></td>
<td><div style="overflow:hidden"><input type="text" name="descp" id="descp" style="width:100%;" class="form-control"></div></td>
<td><input type="text" name="hsn" id="hsn" style="width:100%;" class="form-control"></td>
<td><input type="text" name="uom" id="uom" style="width:100p%;" class="form-control"></td>
<td><input type="text" name="qtybilled" id="qtybilled" style="width:100%;" class="form-control"></td>
<td><input type="text" name="qtyactual" id="qtyactual" style="width:100%;" class="form-control"></td>
<td><input type="text" name="rate" id="rate" style="width:100%;" class="form-control"></td>
<td><input type="text" name="totall" id="totall" style="width:100%;" class="form-control"></td>
<td><input type="button" name="add" id="add" value="Add" class="btn btn-info mr-2" style="margin-top: 15px; float: right;"></td>

		  </tr>
		  </table>

					  <table class="table table-striped table-bordered" width="100%">
		  		 <tr>
	<td style="text-align:left;" colspan="2">TOTAL</td>
<td style="text-align:center;" ><input type="text" name="totm" id="totm" class="form-control" readonly></td>
		  </tr>    
		  
		  
	
		  </table>		
          </div>
          </div>
		  
		  
		  
		  <div class="row" style="margin: auto;">
          <div class="col-lg-12">
                <div class="form-group">
                  <input type="submit" name="save" id="save" value="save" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
                </div>
              </div>
          </div>
	  
	 </form> 
	  
	  
	  
	  
	  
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
