<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

$edt = date('d-m-Y');
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
}

if(isset($_GET['org']))
{
	$orgs = $_GET['org'];
	$orgm = " and x.org = '$orgs'";
	
}
else
{
	$orgm = "";
	
}

?>

<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
  </script>
  
  <script>
    
function subProjLoad()
{


	var org = document.getElementById('org').value;
	var trans = document.getElementById('trans').value;
	var invno = document.getElementById('invno').value;
	var st = document.getElementById('st').value;
	var pr_id = document.getElementById('pr_id').value;
	
	
	

		$('#loadsbv').load('get_subproj_for_debit_note.php?org='+org+'&trans='+trans+'&invno='+invno+'&st='+st+'&pr_id='+pr_id).fadeIn('fast');
        getDetails();
	
}
function projLoadforTransport()
{
	
	var st = document.getElementById('st').value;
	var org = document.getElementById('org').value;
	var trans = document.getElementById('trans').value;
	var invno = document.getElementById('invno').value;
	
	if(org == "")
	{
		alert('Please select organization first .......');
	}
	else
	{
	
		$('#loadproj').load('loadprojectfortransportdebitnote.php?trans='+trans+'&org='+org+'&st='+st+'&invno='+invno).fadeIn('fast');
		subProjLoad();
		
		
		
	}
		
}  


function getst()
{
	var invno = document.getElementById('invno').value;
	var org = document.getElementById('org').value;
	var trans = document.getElementById('trans').value;
	
	if(invno != "")
	{
		$('#loadstate').load('tran_st.php?invno='+invno).fadeIn('fast');
		$('#loadtbk').load('debitnote_tran_table.php?invno='+invno+'&org='+org+'&trans='+trans).fadeIn('fast');
	//projLoadforTransport();
	}
	else
	{
		$("#loadtbk").hide();
	}

	
}


function invcLoadForTransport()
{
	var org = document.getElementById('org').value;
	var trans = document.getElementById('trans').value;
	
	if(org == "")
	{
		
		alert('Please select Organization first .....');
		loaduPage();
	}
	else
	{
		
		if(trans == "")
		{
			
			alert('Please select transporter name ........');
		}
		else
		{
			
			$('#loadinv').load('getinvfortransporterdebitnote.php?org='+org+'&trans='+trans).fadeIn('fast');
		
		}
	}   
}

function getDetails()
{

	var uniqs = document.getElementById('uniqs').value;
	var invno = document.getElementById('invno').value;
	
    //$('#loadtbk').load('debitnote_tran_table.php?uniqs='+uniqs+'&invno='+invno).fadeIn('fast');
   
}

</script>

<script>

	$(document).ready(function(){
		// trans dtyp invno st  pr_id subproj descpp
	$("#submit_trns").click(function(){
		
	var trans = $("#trans").val();	
	//var dtyp = $("#dtyp").val();
	var invno = $("#invno").val();
	var st = $("#st").val();
	var pr_id = $("#pr_id").val();
	var subproj = $("#subproj").val();
	var descpp = $("#descpp").val();
	
	

	if( trans ==''){
	$('#trans').css("border","2px solid #ec1313");
	alert("Select Transporter ..........");
	$("#trans").focus();
	return false;
	}
	
	
	
	
	if( invno ==''){
	$('#invno').css("border","2px solid #ec1313");

	alert("Please enter invoice no. ......");
	$("#invno").focus();
	return false;
	}
	

	
   if( st ==''){
	$('#st').css("border","2px solid #ec1313");
	alert(" State ..........");
	$("#st").focus();
	return false;
	}

	
	if(pr_id ==''){
	$('#pr_id').css("border","2px solid #ec1313");
	alert("Please select project ......");
	$("#pr_id").focus();
	return false;
	}

	if( subproj ==''){
	$('#subproj').css("border","2px solid #ec1313");
	alert("Select sub project .......");
	$("#subproj").focus();
	return false;
	}	
	
	if( descpp ==''){
	$('#descpp').css("border","2px solid #ec1313");
	alert("Enter Description .......");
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


	

						<div class="col-lg-12" > 

							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="vendnm">Transporter Name</label>
						      
							<?php
							$matt = mysqli_query($con,"select x.* , y.transport_name from transport_entry x, prj_transport y where x.transporter = y.id and y.status='1' $orgm") or die(mysqli_error($con));
							
								
								
							?>
							<select name="trans" id="trans" class="form-control" onchange="invcLoadForTransport()" required>
								<option value="">---Select---</option>
								<?php while ($rowmt = mysqli_fetch_object($matt)) { ?>
								<?php echo "<option value='" . $rowmt->transporter ."'>" . $rowmt->transport_name."</option>";
								} ?>
							</select>
							 </div>
							</div>
							
						<!-- <div class="col-lg-3">
							 <div class="form-group">
							   <label for="dtyp">Debit Type</label>
						       <select name="dtyp" id="dtyp" class="form-control">
							   <option value="">---Select---</option>
							   </select>
							 </div>
							</div> -->
							
							
							
							
						 <div class="col-lg-3">
							 <div class="form-group">
							   <label for="invno">Invoice No</label>
							   
							 <div id="loadinv">
							 
							 <select name="invno" id="invno" class="form-control">
								<option value="">---Select---</option>
							
							 </select>
								
								</div>
							
							 </div>
							</div> 
							
	
						 <div class="col-lg-3">
							 <div class="form-group">
							   <label for="st">State</label>
							   <div id="loadstate">
						<select name="st" id="st" class="form-control">
						<option value="">---Select State---</option>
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
							   <label for="subproj">Sub Project</label>
						        <div id="loadsbv">
								<select name="subproj" id="subproj" class="form-control" required>
								<option value="">Select Sub Project</option>
								</select>
								</div>
							 </div>
							</div>
							
				
						


							</div>
							
							<div class="col-lg-12">
						   <div id="loadtbk"></div>
						   </div>

			
					<div class="col-lg-12">
					<div class="col-lg-12">
							 <div class="form-group">
							   <label for="descpp">Narration</label>
						       <textarea name="descpp" id="descpp" class="form-control" ></textarea>
							 </div>
							 </div>
							 </div>

			

	 
					

				<div class="col-lg-12"><br>
				   <input type="submit" name="submit_trns" id="submit_trns"
                     value="submit" class="btn btn-success mr-2" style="float:right;">
				   </div> 
				   
				  
					<script type="text/javascript">
					$(function() {
					$("#trans").chosen();
					$("#dtyp").chosen();
					$("#invno").chosen();
					$("#st").chosen();
					$("#pr_id").chosen();
					$("#subproj").chosen();
					});
					</script>
				  

				   
			  
				

