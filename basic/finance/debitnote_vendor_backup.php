<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

// enteredby empcode ddt hed vendnm invno st org pr_id jobordr dtyp descpp

$edt = date('d-m-Y');
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
}
?>

<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
  </script>
  
  <script>
function projLoad()
{
	var org = document.getElementById('org').value;
	var vv = document.getElementById('vendnm').value;
	$('#loadproj').load('get_project_for_debit_note.php?id='+vv+'&org='+org).fadeIn('fast');
}  
  
function jobordLoad()
{
	var org = document.getElementById('org').value;
	var vndr = document.getElementById('vendnm').value;
	var pr_id = document.getElementById('pr_id').value;
	
	if(org != "")
	{
		$('#loadjobord').load('get_joborder_for_debit_note.php?vendnm='+vndr+'&pjid='+pr_id+'&org='+org).fadeIn('fast');
	}
	else
	{
		$('#loadjobord').load('get_joborder_for_debit_note.php?vendnm='+vndr+'&pjid='+pr_id).fadeIn('fast');
	}
	
	
}

function getst()
{
	var invno = document.getElementById('invno').value;

	$('#loadstate').load('getst_vndr.php?invno='+invno).fadeIn('fast');
}


function invcLoad()
{
	var vendnm = document.getElementById('vendnm').value;
	
    $('#loadinv').load('get_inv_for_debit_note_vendor.php?vendnm='+vendnm).fadeIn('fast');
   
}

function getDetails()
{
	var jobordr = document.getElementById('jobordr').value;
	var invno = document.getElementById('invno').value;
	
    $('#loadtbk').load('debitnote_vend_table.php?jobordr='+jobordr+'&invno='+invno).fadeIn('fast');
   
}


/*
function getTbl(va)
{
	if(va == 1)
	{
		var tblnm = document.getElementById('tblnm').value;
		var colnm = document.getElementById('colnm').value;
		var nms = document.getElementById('nm').value;
		var invno = document.getElementById('invno').value;
		
		
		$('#loadtb').load('debitnote_vend_table.php?nms='+nms+'&invno='+invno+'&tblnm='+tblnm+'&colnm='+colnm).fadeIn('fast');
		
	}
	else
	{
		$("#loadtb").hide();
	}
	
	
}
*/

</script>
<script>
/*function getDtls()
{
	var billstate = "";
	billstate = document.getElementById('billstate').value;
	if(billstate=="")
	{
		
		$('#showtable').load('getdtls_vendor.php').fadeIn('fast');
	}
	else if(billstate != "")
	{
		$('#showtable').load('getdtls_vendor.php?bst='+billstate).fadeIn('fast');
	}
	
}*/

</script>



<script>

	$(document).ready(function(){
		// enteredby empcode ddt hed vendnm invno st org pr_id jobordr dtyp descpp
	$("#submit_vendor").click(function(){
		
	
	var invtp = $("#invtp").val();
	var invno = $("#invno").val();
	var dtt = $("#dtt").val();
	var st = $("#st").val();
	var vendnm = $("#vendnm").val();
	var pr_id = $("#pr_id").val();
	var jobordr = $("#jobordr").val();
	var dtyp = $("#dtyp").val();
	var descpp = $("#descpp").val();
	
	
	
	if( vendnm ==''){
	$('#vendnm').css("border","2px solid #ec1313");
	alert("Select Vendor ..........");
	$("#vendnm").focus();
	return false;
	}	
	
   if( invno ==''){
	$('#invno').css("border","2px solid #ec1313");
	alert("Select invoice no. ......");
	$("#invno").focus();
	return false;
	}  
	
	if( st ==''){
	$('#st').css("border","2px solid #ec1313");
	alert("Select State. ......");
	$("#st").focus();
	return false;
	}
	
	if( org ==''){
	$('#org').css("border","2px solid #ec1313");
	alert("Select Organization ..........");
	$("#org").focus();
	return false;
	}	
	
	if( pr_id ==''){
	$('#pr_id').css("border","2px solid #ec1313");
	alert("Select Project ..........");
	$("#pr_id").focus();
	return false;
	}
	
	
	if( jobordr ==''){
	$("#jobordr").css("border","2px solid #ec1313");
	alert("Select Job-order .........");
	$("#jobordr").focus();
	return false;
	}	
	
	if( descpp ==''){
	$("#descpp").css("border","2px solid #ec1313");
	alert("Enter Description .........");
	$("#descpp").focus();
	return false;
	}
	else 
	{
		return true;
	}
	
	
	});
	}); 

</script>
<script>
    $(function () {
        $('#ddt').datetimepicker({format:'YYYY-MM-DD'});
    });
</script>
<!-- SELECTIZE CDNs -->
<?php
	$mat = "SELECT * FROM `prj_material` WHERE `status`= '1'";
	$ftchmat = mysqli_query($con,$mat); 
?>


<?php
	$prj = "SELECT * FROM `prj_project` WHERE `status`= '1'";
	$ftchprj = mysqli_query($con,$prj); 
?>
	
	
						<div class="col-lg-12" >
						

							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="vendnm">Vendor Name</label>
						      
							<?php
								$matt = "SELECT * FROM `prj_vendor` WHERE `status`= '1' order by vendor_name asc";
								$ftchmatt = mysqli_query($con,$matt); 
							?>
							<select name="vendnm" id="vendnm" class="form-control" onchange="projLoad(),invcLoad()">
								<option value="">Select Vendor</option>
								<?php while ($rowmt = mysqli_fetch_object($ftchmatt)) { ?>
								<?php echo "<option value='" . $rowmt->id ."'>" . $rowmt->vendor_name."</option>";
								} ?>
							</select>
							 </div>
							</div>
							
						 <div class="col-lg-3">
							 <div class="form-group">
							   <label for="invno">Invoice No</label>
							   
							 <div id="loadinv">
							 
							 <select name="invno" id="invno" class="form-control">
								<option value="">---Select Org---</option>
							
							 </select>
								
								</div>
							
							 </div>
							</div> 
							
							
						  <div class="col-lg-3">
							 <div class="form-group">
							   <label for="st">State</label>
							   <div id="loadstate">
						<select name="st" id="st" class="form-control">
						<option value="">---Select Org---</option>
						</select>
							 </div>
							</div>
							</div>
							

					
							
							
							
					
							
								<div class="col-lg-3">
								<div class="form-group">
									<label for="pr_id">Project Name</label>
						           <div id="loadproj">
								   <select name="pr_id" id="pr_id" class="form-control">
									<option value="">Select Project</option>
									</select>
								   </div>
								</div>
							</div>
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="jobordr">Job Order</label>
						        <div id="loadjobord">
								<select name="jobordr" id="jobordr" class="form-control">
								<option value="">Select Job-order</option>
								</select>
								</div>
							 </div>
							</div>
							
						<div class="col-lg-3">
							 <div class="form-group">
							   <label for="dtyp">Debit Type</label>
						       <select name="dtyp" id="dtyp" class="form-control">
							   <option value="">---Select---</option>
							   </select>
							 </div>
							</div> 
						


							</div>
							
							<div class="col-lg-12">
						   <div id="loadtbk"></div>
						   </div>

			
					<div class="col-lg-12">
					<div class="col-lg-12">
							 <div class="form-group">
							   <label for="descpp">Nerration.</label>
						       <textarea name="descpp" id="descpp" class="form-control" ></textarea>
							 </div>
							 </div>
							 </div>

			

	 
					

				<div class="col-lg-12"><br>
				   <input type="submit" name="submit_vendor" id="submit_vendor"
                     value="submit" class="btn btn-success mr-2" style="float:right;">
				   </div> 

				   
			    
				
<script type="text/javascript">
$(function() {
$("#vendnm").chosen();
});
</script>
