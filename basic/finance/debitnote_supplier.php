<?php 
require_once('../auth.php'); 
require_once('../config.php'); 
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
}
$edt = date('Y-m-d');

if(isset($_GET['org']))
{
	$orgs = $_GET['org'];
	$orgm = " and x.org_id = '$orgs'";
	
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



function getState()
{
	var supid = document.getElementById('nm').value;
	var invno = document.getElementById('invval').value;

	$('#loadstate').load('get_statefromgst.php?supid='+supid+'&invno='+invno).fadeIn('fast');
}

function getInvoice()
{
	var nms = document.getElementById('nm').value;
	
  $('#loadinv').load('get_inv.php?nms='+nms).fadeIn('fast');
  
  
    
}
function getTbl(val,va)
{
	if(va == 1)
	{
		
		$('#loadtb').load('debitnote_sup_table.php?invno='+val).fadeIn('fast');
		
	}
	else
	{
		$("#loadtb").hide();
	}
	
	
}

</script>

<script>

	/*$(document).ready(function(){
		$("#submit").click(function(){
			var org = $("#org").val();	
			var ddt = $("#ddt").val();	
			var hed = $("#hed").val();	
			var nm = $("#nm").val();	
			var st = $("#st").val();
			var invno = $("#invno").val();
			//var dtyp = $("#dtyp").val();
			var descpp = $("#descpp").val();
			var tam = $("#tam").val();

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
			
			if( nm ==''){
			$("#nm").css("border","2px solid #ec1313");
			alert("Select Name .........");
			$("#nm").focus();
			return false;
			}	
			
			if( st ==''){
			$("#st").css("border","2px solid #ec1313");
			alert("Select State .........");
			$("#st").focus();
			return false;
			}
			
			
			if( invno ==''){
			$('#invno').css("border","2px solid #ec1313");
			alert("Please enter invoice no. ......");
			$("#invno").focus();
			return false;
			}
			
			if( descpp ==''){
			$('#descpp').css("border","2px solid #ec1313");
			alert("Description. ......");
			$("#descpp").focus();
			return false;
			}

			if(tam=='' || tam<1){
				$("#errormsg").html("! Please Enter a Valid Quantity to be Returned.");
				$("#errordiv").show();
				return false;
			}else{
				$("#errormsg").html("");
				$("#errordiv").hide();
				return true;
			}		

		});
	});*/ 

</script>

<script>
    $(function () {
        $('#ddt').datetimepicker({format:'YYYY-MM-DD'});
    });
</script>
<!-- SELECTIZE CDNs -->

	<div class="col-lg-12" >
		<div class="col-lg-4">
			<div class="form-group">
			<label for="nm">Name</label>
				<select name="nm" id="nm" class="form-control" onchange="getInvoice()">
					<option value="">---Select---</option>
					<?php  $sss = mysqli_query($con,"select x.* , y.supplier_name from fin_inv_proc_supplier x, prj_supplier y where x.suplr_id = y.id and y.status='1' $orgm group by y.id") or die(mysqli_error($con));
					while($rs = mysqli_fetch_object($sss)){
						$idk = $rs->suplr_id;
						$supplier_name = $rs->supplier_name; ?>
						<option value="<?php echo $idk; ?>"><?php echo $supplier_name; ?></option>
					<?php } ?>
				</select>
			</div>
		</div>
		<div class="col-lg-4">
			<div class="form-group">
				<label for="invno">Invoice No</label>
				<div id="loadinv">
					<select name="invno" id="invno" class="form-control" >
						<option value="">---Select---</option>
					</select>
				</div>
			</div>
		</div> 
		<div class="col-lg-4">
			<div class="form-group">
				<label for="st">State</label>
				<div id="loadstate">
					<input type="text" name="st" id="st" class="form-control" readonly>
					<input type="hidden" name="po_no" id="po_no" class="form-control">
				</div>
			</div>
		</div>
		<!--	<div class="col-lg-3">
		<div class="form-group">
		<label for="dtyp">Debit Type</label>
		<select name="dtyp" id="dtyp" class="form-control">
		<option value="">---Select---</option>
		</select>
		</div>
		</div> -->
	</div>							
	<div class="col-lg-12">
		<div id="loadtb"></div>
	</div>
	<!-- <div class="col-lg-12">
		<div class="col-lg-12">
			<div class="form-group">
				<label for="descpp">Narration</label>
				<textarea name="descpp" id="descpp" class="form-control" ></textarea>
			</div>
		</div>
	</div>
	<div class="col-lg-12">
		<div class="col-lg-10">
			<div class="col-lg-12" id="errordiv" style="display:none;" align="center">
				<strong style="color:red;font-size: 14px;" id="errormsg"></strong>
			</div>
		</div>
		<div class="col-lg-2" align="right">
			<input type="submit" name="submit" id="submit" value="submit" class="btn btn-success mr-2" style="float:right;">
		</div>
	</div>   -->                            
			
			
<script type="text/javascript">
$(function() {
$("#nm").chosen();
$("#invno").chosen();
});
</script>
				

