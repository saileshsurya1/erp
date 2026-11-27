<?php 
	require_once('../../auth.php'); 
	require_once('../../config.php');
?>

<?php
if(isset($_GET['id']) && isset($_GET['coltn'])){
	$id=$_GET['id'];
	$coltn=$_GET['coltn'];
	$query = mysqli_query($con,"select * from dolr_pymnt_entry where ordr_no='$id'");
	$fetch = mysqli_fetch_object($query);
	$rdid=$fetch->id;
}
if(isset($_GET['eid']) && isset($_GET['odrno']) ){
	$eid=$_GET['eid'];
	$odrno=$_GET['odrno'];  
	$query = mysqli_query($con,"select * from dolr_paymnt_rqst_coltndtl where dolr_py_rqid='$eid'");
	$fetch = mysqli_fetch_object($query);

	// $query1 = mysqli_query($con,"select * from dolr_pymnt_entry where ordr_no='$odrno'");
	// $fetch1 = mysqli_fetch_object($query1);
	// $editorderid=$fetch1->id;
	// echo "<br><br><br>odrno = $odrno and  editorderid = $editorderid <br><br><br>";
	
} ?>

<script type="text/javascript">
	var y =100;
	$(".add_field_button").click(function(e){ //on add input button click
	e.preventDefault(); 

	$("#dlrtbl > tbody:nth-last-child(2)").append('<tr id="append">'
		+'<td><select class="form-control"  id="positn'+y+'" data-id="'+y+'" name="positn[]" required><?php echo '<option value="">'."--Select Position--".'</option>'; if(isset($_GET['id']) && isset($_GET['coltn']))	{ $id=$_GET['id']; $coltn=$_GET['coltn']; $sqlqwerty=mysqli_query($con,"SELECT y.`id`,y.`postn`  FROM `dolr_pymnt_entry_detls` x,`dolr_postn` y WHERE x.`postn`=y.`id` and dlr_pymnt_entry_id='$rdid' "); } if(isset($_GET['eid']) && isset($_GET['odrno']) ) { $odrno=$_GET['odrno']; $eid=$_GET['eid']; $sqlqwerty=mysqli_query($con,"SELECT y.`id`,y.`postn`  FROM `dolr_pymnt_entry_detls` x,`dolr_postn` y WHERE x.`postn`=y.`id` and dlr_pymnt_entry_id='$odrno' "); } while($fetchpostn=mysqli_fetch_object($sqlqwerty)){ echo '<option value="'.$fetchpostn->id.'">'.$fetchpostn->postn.'</option>'; }?> </select></td>'
		+'<td><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input class="form-control  calalwd" type="text" name="frallowed[]" id="frallowed'+y+'" value="" readonly></div></td>'
		+'<td><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input class="form-control" type="text" name="frpaid[]" id="frpaid'+y+'" value="" readonly></div></td>'
		+'<td><div class="input-group"><input class="form-control sumprcnt" type="text" name="frprcnt[]" id="frprcnt'+y+'" value="" readonly><span class="input-group-addon"><i class="fa fa-percent"></i></span></div></td>'
		+'<td><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input class="form-control sumamnt" type="text" name="framnt[]" id="framnt'+y+'" value="" readonly></div></td>'
		+'<td><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input class="form-control sumadl" type="text" name="fradlamnt[]" id="fradlamnt'+y+'" data-id="'+y+'" value=""></div></td>'
		+'<td><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input class="form-control sumofamnt" type="text" name="frttlamnt[]" id="frttlamnt'+y+'" value="" readonly></div></td>'
		+'<td align="center"><button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X </button> </td></tr>');


		$("#positn"+y).change(function(){
		var did = $(this).attr("data-id");	
		pstnchng(did);
		nwamnt();
		})
		function pstnchng(did)
		{			
			//alert("under pstnchng"+did);
			var position=$('#positn'+did).val();

			//alert(position);
			var ordernoid=$("#ordernoid").val();
			//alert(position+" "+ordernoid);
			if( ordernoid != '')
			{
				$.ajax({
				  url:"postnordr.php",
				  data:{ordrno:ordernoid,postn:position},
				  type:'POST',
				  success:function(hulk)
				  {
				    var pd = $.trim(hulk);
				    $("#frprcnt"+did).val(pd);
				    //alert(pd);
				    dtaupld(pd,did);
				  }
				});
			}
		}
		function dtaupld(frprcnt,did)
		{
			//alert("Under Dtauplod = "+did);
			var coltn=$('#coltn').val();
			var adlamnt=$('#fradlamnt'+did).val();
			var allowed=(coltn*frprcnt)/100;
			$('#frallowed'+did).val(allowed);

			var colnexptd=$('#colnexptd').val();
			var framnt=(colnexptd*frprcnt)/100;
			$('#framnt'+did).val(framnt);
			var nwamt=+framnt + +adlamnt;
			$('#frttlamnt'+did).val(nwamt);
			var odrno=$("#ordernoid").val();
			var positn=$('#positn'+did).val();
			$.ajax(
			{
			  url:"postnordr.php",
			  data:{ordrno:odrno,pstn:positn},
			  type:'POST',
			  success:function(hulk)
			  {
			    var pd = $.trim(hulk);
			    $('#frpaid'+did).val(pd);
			  }
			});
			totalpercentage();
			totalamount();
			totaladl();
			totalsum();
		}
		$("#fradlamnt"+y).keyup(function()
		{
			var did = $(this).attr("data-id");
			var adlamnt=$('#fradlamnt'+did).val();
			var framnt= $('#framnt'+did).val();
			var nwamnt=+adlamnt + +framnt;
			$('#frttlamnt'+did).val(nwamnt);
			totaladl();
			totalsum();
		});
		y++;
	}); 

	$("#dlrtbl").on("click","#remove_field", function(e){ //user click on remove text
    e.preventDefault();
    $(this).closest('tr').remove();
    totalpercentage();
    totalamount();
    totaladl();
    totalsum(); 
	});
</script>

<input type="hidden" class="form-control" name="odrno" id="odrno"  value="<?php  echo $odrno;   ?>">
<input type="hidden" class="form-control" name="ordernoid" id="ordernoid"  value="<?php  if(isset($_GET['id']) && isset($_GET['coltn']))	{  echo $rdid; } if(isset($_GET['eid']) && isset($_GET['odrno']) ) { echo $odrno; }  ?>">
<input type="hidden" class="form-control" name="coltn" id="coltn"  value="<?php  echo $coltn;   ?>">

	<div class="col-lg-3"> 
		<div class="form-group">
			<label for="ltr_ctg_nm"> Billing Amount : </label>
			<div class="input-group">
			<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
			<input type="text" step="0.01" class="form-control" name="bilamnt" id="bilamnt"  value="<?php if(isset($_GET['eid']) && isset($_GET['odrno']) ) { if($fetch->coltnbilamnt!=''){ echo "$fetch->coltnbilamnt"; } else{ echo "NA";} } ?>">
			</div> 
		</div>
	</div>
	<div class="col-lg-3">              
		<div class="form-group">
			<label for="ltr_ctg_nm">Deduction % :</label>
			<div class="input-group">
			<input type="text" step="0.01" class="form-control" name="dednprcnt" id="dednprcnt"   value="<?php if(isset($_GET['eid']) && isset($_GET['odrno']) ) { if($fetch->coltndednprcnt!=''){ $dednprcnt=$fetch->coltndednprcnt; echo "$dednprcnt"; } }else{ $dednprcnt=$fetch->dedn_prcnt; echo $dednprcnt;  }  ?>"    readonly>
			<span class="input-group-addon"><i class="fa fa-percent"></i></span>
			</div>
		</div>
	</div>
	<div class="col-lg-3">
		<div class="form-group">
			<label for="ltr_ctg_nm">Deduction Amount :</label>
			<div class="input-group">
			<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
			<input type="text" step="0.01" class="form-control" name="coltndednamnt" id="coltndednamnt" value="<?php if(isset($_GET['eid']) && isset($_GET['odrno']) ) { if($fetch->coltndednamnt!=''){ echo "$fetch->coltndednamnt"; } else{ echo "NA";} }  ?>" readonly>
			</div>
		</div>
	</div>
	<div class="col-lg-3">
		<div class="form-group">
			<label for="ltr_ctg_nm">Collection Expected :</label>
			<div class="input-group">
			<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
			<input type="text" step="0.01" class="form-control" name="colnexptd" id="colnexptd"  value="<?php if(isset($_GET['eid']) && isset($_GET['odrno']) ) { if($fetch->colnexptd!=''){ echo "$fetch->colnexptd"; } else{ echo "NA";} }  ?>" readonly>
			</div>
		</div>
	</div>
	<div class="col-lg-3">              
		<div class="form-group">
			<label for="ltr_ctg_nm">Percentage :</label>
			<div class="input-group">
			<input type="text" step="0.01" class="form-control" name="prcntg" id="prcntg"   value="<?php if(isset($_GET['eid']) && isset($_GET['odrno']) ) { if($fetch->prcntg!=''){ $prcnt=$fetch->prcntg; echo "$prcnt"; } }else{ $prcnt=$fetch->col_prcnt; echo $prcnt;  }  ?>" readonly>
			<span class="input-group-addon"><i class="fa fa-percent"></i></span>
			</div>		
			
		</div>
	</div>
	<div class="col-lg-3">
		<div class="form-group">
			<label for="ltr_ctg_nm">Amount :</label>
			<div class="input-group">
			<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
			<input type="text" step="0.01" class="form-control" name="amnt" id="amnt" placeholder="Enter Request Value" autocomplete="off" value="<?php if(isset($_GET['eid']) && isset($_GET['odrno']) ) { if($fetch->amnt!=''){ echo "$fetch->amnt"; } else{ echo "NA";} }  ?>" readonly>
			</div> 
		</div>
	</div>
<table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
	<thead>
		<tr>
			<th>Position</th>
			<th>Allowed</th>
			<th>Paid</th>
			<th>% on CV</th>
			<th>Amount</th>
			<th>Additional Amount</th>
			<th>Total Amount</th>
			<th>Add</th>
		</tr>
	</thead>
	<tbody class="input_fields_wrap">
		<?php 	
		if(isset($_GET['id']) && isset($_GET['coltn'])){?>
		<tr>
			<td>
				<select class="form-control" name="positn[]" id="positn" required>
				<?php	
				echo '<option value="">'."--Select Position--".'</option>';				
				$sqlqwerty=mysqli_query($con,"SELECT y.`id`,y.`postn`  FROM `dolr_pymnt_entry_detls` x,`dolr_postn` y WHERE x.postn=y.id and dlr_pymnt_entry_id='$rdid'");
				while($fetchpostn=mysqli_fetch_object($sqlqwerty)){
				echo '<option value="'.$fetchpostn->id.'">'.$fetchpostn->postn.'</option>';
				} ?>
            	</select>
            </td>
			<td>
				<div class="input-group">
					<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
					<input class="form-control  calalwd" type="text" name="frallowed[]" id="frallowed" value="" readonly>
				</div>
			</td>
			<td><div class="input-group">
					<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
					<input class="form-control" type="text" name="frpaid[]" id="frpaid" value="" readonly>
				</div>
			</td>
			<td>
				<div class="input-group">
					<input class="form-control sumprcnt" type="text" name="frprcnt[]" id="frprcnt" value="" readonly>
					<span class="input-group-addon"><i class="fa fa-percent"></i></span>
				</div>
			</td>
			<td>  <!--  -->
				<div class="input-group">
					<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
					<input class="form-control sumamnt" type="text" name="framnt[]" id="framnt" value="" readonly>
				</div>
			</td>
			<td>
				<div class="input-group">
					<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
					<input class="form-control sumadl" type="text" name="fradlamnt[]" id="fradlamnt" value="">
				</div>
			</td>
			<td>
				<div class="input-group">
					<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
					<input class="form-control sumofamnt" type="text" name="frttlamnt[]" id="frttlamnt" value="" readonly>
				</div>
			</td>
			<td>
				<button class="btn btn-primary btn-xs add_field_button">+</button>
            </td>
        </tr>
<?php } ?>

<?php
if(isset($_GET['eid']) && isset($_GET['odrno']) ){
$odrno=$_GET['odrno'];
$eid=$_GET['eid'];
$sqlquery=mysqli_query($con,"SELECT x.`id` as postnid,x.`postn`,y.* FROM `dolr_postn` x,`dolr_paymnt_rqst_coltndtl_otherdtl` y WHERE x.`id`=y.`position` and y.`dolr_py_rqid`='$eid'");
$i=1;
$t=200;
$z=1;
while($data=mysqli_fetch_object($sqlquery)){
?>
		<tr id="append">
			<td>
				<select class="form-control" name="positn[]" id='<?php echo "positn$t"; ?>'    required>
				<?php
				echo '<option value="'.$data->postnid.'">'.$data->postn.'</option>';
				echo '<option value="">'."--Select Position--".'</option>';
				 $sqlqwerty=mysqli_query($con,"SELECT y.`id`,y.`postn`  FROM `dolr_pymnt_entry_detls` x,`dolr_postn` y WHERE x.postn=y.id and dlr_pymnt_entry_id='$odrno' ");
				 while($fetchpostn=mysqli_fetch_object($sqlqwerty)){
				 echo '<option value="'.$fetchpostn->id.'">'.$fetchpostn->postn.'</option>';
				} ?>
            	</select>
            </td>
			<td>
				<div class="input-group">
				<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
				<input class="form-control calalwd" type="text" name="frallowed[]" id='<?php echo "frallowed$t"; ?>' value="<?php echo $data->allowed; ?>" readonly>
				</div>
			</td>
			<td>
				<div class="input-group">
					<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
					<input class="form-control" type="text" name="frpaid[]" id='<?php echo "frpaid$t"; ?>' value="<?php echo $data->paid; ?>" readonly>
				</div>
			</td>
			<td>
				<div class="input-group">
				<input class="form-control sumprcnt" type="text" name="frprcnt[]" id='<?php echo "frprcnt$t"; ?>' value="<?php echo $data->prcnt_coltn; ?>" readonly>
				<span class="input-group-addon"><i class="fa fa-percent"></i></span>
				</div>
			</td>
			<td>
				<div class="input-group">
					<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
					<input class="form-control sumamnt" type="text" name="framnt[]" id='<?php echo "framnt$t"; ?>' value="<?php echo $data->amount; ?>" readonly>
				</div>
			</td>
			<td>
				<div class="input-group">
					<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
					<input class="form-control sumadl" type="text" name="fradlamnt[]" id='<?php echo "fradlamnt$t"; ?>'   data-id='<?php echo $t; ?>' value="<?php echo $data->adl_amnt; ?>">
				</div>
			</td>
			<td>
				<div class="input-group">
					<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
					<input class="form-control sumofamnt" type="text" name="frttlamnt[]" id='<?php echo "frttlamnt$t"; ?>' value='<?php echo "$data->totl_amnt"; ?>' readonly>
				</div>
			</td>
<script type="text/javascript">
$(document).ready(function(){
	$("#fradlamnt<?php echo  $t; ?>").keyup(function()
	{			
		//alert("works..");
		var adlamnt=$("#fradlamnt<?php  echo $t; ?>").val();
		
		var framnt= $("#framnt<?php echo $t; ?>").val();
		var nwamnt=+adlamnt + +framnt;
		//alert(" nwamnt = "+nwamnt+" framnt "+framnt);
		$("#frttlamnt<?php echo $t; ?>").val(nwamnt);
		totaladl();
		totalsum();
	});
      $("#positn<?php echo $t; ?>").change(function(){ 
	   var positn=$("#positn<?php echo $t; ?>").val();
	   var odrno=$("#ordernoid").val();
       //alert(positn + " "+odrno);
       if( odrno != '')
		{
		$.ajax({
		  url:"postnordr.php",
		  data:{ordrno:odrno,postn:positn},
		  type:'POST',
			  success:function(hulk)
			  {
			    var pd = $.trim(hulk); 
			    $("#frprcnt<?php echo $t; ?>").val(pd);
				var coltn=$('#coltn').val();
				var adlamnt=$("#fradlamnt<?php echo $t; ?>").val();
				var allowed=(coltn*pd)/100;
				$("#frallowed<?php echo $t; ?>").val(allowed);
				var colnexptd=$('#colnexptd').val();
				var framnt=(colnexptd*pd)/100;
				$("#framnt<?php echo $t; ?>").val(framnt);
				var nwamt=+framnt + +adlamnt;
				$("#frttlamnt<?php echo $t; ?>").val(nwamt);

				$.ajax(
				{
				  url:"postnordr.php",
				  data:{ordrno:odrno,pstn:positn},
				  type:'POST',
				  success:function(hulk)
				  {
				    var pd = $.trim(hulk);
				    $("#frpaid<?php echo $t; ?>").val(pd);
				  }
				});

				
				totalpercentage();
				totalamount();
				totaladl();
				totalsum();
			  }
			});
		}
      });
});
</script>

			<td>
				<?php if($z==1){ ?>
				<button class="btn btn-primary btn-xs add_field_button"> + </button>
				<?php }else{ ?>
				<button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X </button>
				<?php } ?>
            </td>
        </tr>
<?php  
$t++;
$z++; } } 
 ?>		
	</tbody>
	<tfoot>
		<tr>
			<th colspan="3">Total</th>
			<td>
				<div class="input-group">
				<input class="form-control" type="text" name="totlprcnt" id="totlprcnt" value="<?php if(isset($_GET['eid'])) { if($fetch->totlprcntcolamnt!=''){ echo "$fetch->totlprcntcolamnt"; } else{ echo "0";} }  ?>" readonly>
				<span class="input-group-addon"><i class="fa fa-percent"></i></span>
				</div>
			</td>
			<td>
				<div class="input-group">
				<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
				<input class="form-control" type="text" name="totlamnt" id="totlamnt" value="<?php if(isset($_GET['eid'])) { if($fetch->totlamnt!=''){ echo "$fetch->totlamnt"; } else{ echo "0";} }  ?>" readonly>
				</div>
			</td>
			<td>
				<div class="input-group">
				<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
				<input class="form-control" type="text" name="ttladlamnt" id="ttladlamnt" value="<?php if(isset($_GET['eid'])) { if($fetch->totladlamnt!=''){ echo "$fetch->totladlamnt"; } else{ echo "0";} }  ?>" readonly>
				</div>
			</td>
			<td>
				<div class="input-group">
				<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
				<input class="form-control" type="text" name="sum" id="sum" value="<?php if(isset($_GET['eid'])) { if($fetch->totlsum!=''){ echo "$fetch->totlsum"; } else{ echo "0";} }  ?>" readonly>
				</div>
			</td>
			<td></td>
		</tr>
	</tfoot>
</table>
<script>
/// calculate  % , ADL , Amount , Total , amount starts here
function totalpercentage(){
	//alert(" inside totalpercentage function");
  var getdata= 0;
  $(".sumprcnt").each(function()
  {
    getdata += +$(this).val();
    //alert(getdata);
  });
  $("#totlprcnt").val(getdata);
  //alert(getdata);
}
function totalamount(){
  var getdata= 0;
  $(".sumamnt").each(function()
  {
    getdata += +$(this).val();
  });
  $("#totlamnt").val(getdata);
}
function totaladl(){
	//alert("totaladl");
  var getdata= 0;
  $(".sumadl").each(function()
  {
    getdata += +$(this).val();
  });
  $("#ttladlamnt").val(getdata);
}
function totalsum(){
  var getdata= 0;
  $(".sumofamnt").each(function()
  {
    getdata += +$(this).val();
  });
  $("#sum").val(getdata);
}
// calculate  % , ADL , Amount , Total , amount ends here



$("#bilamnt").keyup(function()
{ 
	billcalcult();
	var colnexptd = $("#colnexptd").val();	
	var coltn = $("#coltn").val();
	$(".sumprcnt").each(function()
	{
	var percnt = $(this).val();
	var totalcaltn=(colnexptd*percnt)/100;
	$(this).closest('#append').find('.sumamnt').val(totalcaltn);
	$(this).closest('#append').find('.sumofamnt').val(totalcaltn);
	var sumofamnt= $(this).closest('#append').find('.sumadl').val();
	var totalamount= +sumofamnt + +totalcaltn;
	$(this).closest('#append').find('.sumofamnt').val(totalamount);

	var framnt = $("#framnt").val();
	var fradlamnt = $("#fradlamnt").val();
	var calamnt=+framnt + +fradlamnt;
	$('#frttlamnt').val(calamnt);
	});
	postnchange();
});
function billcalcult()
{
	var dednprcnt = $("#dednprcnt").val();
	var bilamnt = $("#bilamnt").val();  

	var prcntg = $("#prcntg").val();
	var vc='';

	if(bilamnt!='')
	{
		var dednamnt=(dednprcnt*bilamnt)/100;
		var dednamnt = dednamnt.toFixed(2);
		$('#coltndednamnt').val(dednamnt);

		var coltnamnt=bilamnt-dednamnt;
		var coltnamnt = coltnamnt.toFixed(2);
		$('#colnexptd').val(coltnamnt);

		var amnt=(coltnamnt*prcntg)/100;
		var amnt = amnt.toFixed(2);
		$('#amnt').val(amnt);
	}else{
		var amnt=0;
		$('#coltndednamnt').val(vc);
		$('#amnt').val(vc);
		$('#colnexptd').val(vc);
	}			
}

$("#positn").change(function(){	
	postnchange();
	nwamnt();
	
})

function postnchange()
{
	var position=$('#positn').val();
	var ordernoid=$("#ordernoid").val();
	// alert("position = "+position+" ordernoid = "+ordernoid);
	if( ordernoid != '')
	{
		$.ajax(
		{
		  url:"postnordr.php",
		  data:{ordrno:ordernoid,postn:position},
		  type:'POST',
		  success:function(hulk)
		  {
		    var pd = $.trim(hulk);
		    $("#frprcnt").val(pd);
		    dataupload(pd);
		  }
		});
	}
}
function dataupload(frprcnt){
 var coltn=$('#coltn').val();
 var adlamnt=$('#fradlamnt').val();
 var allowed=(coltn*frprcnt)/100;

var allowed = allowed.toFixed(2);
  $('#frallowed').val(allowed);


 var colnexptd=$('#colnexptd').val();
 var framnt=(colnexptd*frprcnt)/100;
 var framnt = framnt.toFixed(2);
 $('#framnt').val(framnt);
 var nwamt=+framnt + +adlamnt;
var nwamt = nwamt.toFixed(2);
 $('#frttlamnt').val(nwamt);
 var position=$('#positn').val();
 var ordernoid=$("#ordernoid").val();
    $.ajax(
		{
		  url:"postnordr.php",
		  data:{ordrno:ordernoid,pstn:position},
		  type:'POST',
		  success:function(hulk)
		  {
		    var pd = $.trim(hulk);
		    $("#frpaid").val(pd);
		  }
		});


totalpercentage();
totalamount();
totaladl();
totalsum();
}

$("#fradlamnt").keyup(function(){
	nwamnt();	
});
function nwamnt(){
var adlamnt=$('#fradlamnt').val();
var framnt= $('#framnt').val();
var nwamnt=+adlamnt + +framnt;
var nwamnt = nwamnt.toFixed(2);
 $('#frttlamnt').val(nwamnt);

 totaladl();
 totalsum();
}

</script>