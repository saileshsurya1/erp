<?php require_once('../config.php'); 

error_reporting(0);

?>

<?php
if(isset($_REQUEST['bill_typeid']) == '2')
{
	$sub_prj_id = $_REQUEST['sp_id'];
	$prj_id  = $_REQUEST['proj_id'];
	$cll_gst = $_REQUEST['clnt_gst'];
	$sstt_gst  = $_REQUEST['st_gst'];
	 $state_frm = $_REQUEST['state_frm'];
	 $state_to  = $_REQUEST['state_to'];
		if(isset($_REQUEST['orgn']) || isset($_REQUEST['state_frm'])){
		$orgn_id = $_REQUEST['orgn'];
       $state_frm = $_REQUEST['state_frm'];
	  $state_to  = $_REQUEST['state_to'];
		$sql = mysqli_query($con,"SELECT gst_no FROM pur_address WHERE org_id='$orgn_id' AND sid='$state_frm'");
		//echo "SELECT gst_no FROM pur_address WHERE org_id='$orgn_id' AND sid='$bill_frm";
$cnt = mysqli_num_rows($sql);
if($cnt > 0){
	$fetch = mysqli_fetch_object($sql);
		$sstt_gst = $fetch->gst_no;

	}
	}
	if(isset($_REQUEST['edit_id'])){
		$edit_id = $_REQUEST['edit_id'];
	}
?>


		<table class="table table-striped">
		<thead>
		<tr> 
						<th>BILLING MS</th>
						<th style="width:20%;">PRODUCT DESCRIPTION</th>
						<th>TOTAL UNIT</th>
						<th>PENDING UNIT</th>
						<th>RATE</th>
						
						<th style="width:8%;">UNIT</th>
						<th>TAXABLE AMOUNT</th>
						<th>IGST</th>
						<th>CGST</th>
						<th>SGST</th>
						<th>GST VALUE</th>
						<th>AMOUNT</th>
						<!-- <th>DETAILS</th> -->
						
					</tr> 
				</thead> 
				<tbody>
					<?php
					$i = 1;
					$sql = "SELECT x.*,y.bms_supply, y.bms_supply_desc,y.id FROM prj_raise_bms x,prj_bms_supply_mstr y WHERE x.prj_id='$prj_id'  AND x.sp_id='$sub_prj_id' AND x.bms_supply_id=y.id";
						$result = mysqli_query($con,$sql);
					while($fetch = mysqli_fetch_object($result)){ ?>

					<tr>
						<td>
							<?php
							if(isset($edit_id)){
							$sql_tt = mysqli_query($con,"SELECT y.* FROM prj_billprint x,prj_amt_details y WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=y.unique_id AND y.bms_id='$fetch->id' AND x.id='$edit_id'");
							$fch = mysqli_fetch_object($sql_tt);
						       }
							?>
							<input type="checkbox" name="chkc[]" id="chcc<?php echo $i;?>" class="chcl" value="<?php echo $fetch->bms_supply;?>" <?php if(isset($edit_id) ){if($fetch->id == $fch->bms_id){ echo"checked";}}?>>
							<?php echo $fetch->bms_supply;?>
							<input type="hidden" name="bms_id<?php echo $fetch->bms_supply;?>" value="<?php echo $fetch->id;?>">
						</td>
						<td><?php echo $fetch->bms_supply_desc;?>
							<input type="hidden" name="bms_desc<?php echo $fetch->bms_supply;?>" id="bms_desc<?php echo $i;?>" value="<?php echo htmlspecialchars($fetch->bms_supply_desc);?>">
						</td>
						<td><?=$fetch->unit_raised?></td>
						<td> 
							<?php
							if(!isset($edit_id)){

							if(isset($fetch->unit_raised)){

								$fu = $fetch->unit_raised;
								//echo $fu;
								$sql2 = mysqli_query($con,"SELECT SUM(y.total_unit) AS sm_supply_unit FROM prj_amt_details y,prj_billprint x WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.bill_type= '2' AND  x.unique_id=y.unique_id AND y.bms_id='$fetch->id' AND x.first_approve_status !='4' AND x.second_approve_status !='4'");
								//echo "SELECT SUM(y.total_unit) AS sm_supply_unit FROM prj_amt_details y,prj_billprint x WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.bill_type= '2' AND  x.unique_id=y.unique_id AND y.bms_id='$fetch->id'";
								$fetch__sm_supply_unit = mysqli_fetch_object($sql2);
								$sum_supply_unit = $fetch__sm_supply_unit->sm_supply_unit;
								$total_supply_unit = $fu - $sum_supply_unit;
								if(isset($total_supply_unit)){
									echo $total_supply_unit;
								}

							}
						}else{
							if(isset($fetch->unit_raised)){

								$fu = $fetch->unit_raised;
								//echo $fu;
								$sql2 = mysqli_query($con,"SELECT SUM(y.total_unit) AS sm_supply_unit FROM prj_amt_details y,prj_billprint x WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.bill_type= '2' AND  x.unique_id=y.unique_id AND y.bms_id='$fetch->id' AND x.first_approve_status !='4' AND x.second_approve_status !='4'");
								//echo "SELECT SUM(y.total_unit) AS sm_supply_unit FROM prj_amt_details y,prj_billprint x WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.bill_type= '2' AND  x.unique_id=y.unique_id AND y.bms_id='$fetch->id'";
								$fetch__sm_supply_unit = mysqli_fetch_object($sql2);
								$sum_supply_unit = $fetch__sm_supply_unit->sm_supply_unit;
								$total_supply_unit = $fu - $sum_supply_unit;
								if(isset($total_supply_unit)){
									echo $total_supply_unit;
								}

						}
					}
								// if(isset($edit_id)){
								// 	$total_supply_unit = $fu;
								// 	echo $total_supply_unit;
								// }
							
							?>
						<input type="hidden" name="total_pend<?php echo $fetch->bms_supply;?>" id="total_pend<?php echo $i;?>" value="<?php if(isset($total_supply_unit)){echo $total_supply_unit;}?>">
						<!-- <td>
							<?php if(isset($edit_id)){ echo "HELLO"; } ?>

							
						</td> -->
						<td>
						<?php
							$result1 = mysqli_query($con,"SELECT x.supply_basic FROM prj_bms_supply_valuation x,prj_bms_valuation y WHERE x.bms_supply_id = '$fetch->id' AND y.project_id='$prj_id' AND y.subprj_id='$sub_prj_id' AND y.unique_id=x.unique_id");
							$count = mysqli_num_rows($result1);
							$fetch_supply = mysqli_fetch_object($result1);
							//echo $fetch_supply->supply_basic;
							?>
						<input type="text" class="form-control" name="rate<?php echo $fetch->bms_supply;?>" id="rate<?php echo $i;?>" value="<?php echo $fetch_supply->supply_basic;?>">
						</td>

							<td>
						<?php if(isset($edit_id)){?>
							<input type="text" name="total_unit<?php echo $fetch->bms_supply;?>" id="total_unit<?php echo $i;?>" value="<?php echo $fch->total_unit?>"  class="form-control" onkeypress="return isNumberKey(event)">

						<?php }else{?>
						<input type="text" name="total_unit<?php echo $fetch->bms_supply;?>" id="total_unit<?php echo $i;?>" value=""  class="form-control"  onkeypress="return isNumberKey(event)">
						<?php
					   }
					  ?>

						</td>


						<td>
						<?php if(isset($edit_id)){
							 echo  $get_taxamount = $fch->total_unit*$fetch_supply->supply_basic;?>

						<?php }else{?>
					<input type="text" class="form-control" name="tax_amount<?php echo $fetch->bms_supply;?>" id="tax_amount<?php echo $i;?>" value="" readonly>
						<?php
					   }
					  ?>

						</td>


						<td>
							<select class="form-control si<?php echo $fetch->bms_supply;?>" name="igst<?php echo $fetch->bms_supply;?>" id="igst<?php echo $i;?>">
									<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.igst =z.id AND y.bms_id = '$fetch->id'");
												$fetch_updt = mysqli_fetch_object($sql_udpt);
												if(mysqli_num_rows($sql_udpt) > 0){
													echo '<option value="'. $fetch_updt->igst . '">' . $fetch_updt->gstslab .'</option>';
												}
											}
											?>
								<option value="">SELECT IGST</option>
								<?php
						$sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";
						$res = mysqli_query($con,$sql_igst);
						while ($fetch_igst = mysqli_fetch_object($res)) {?>
							<option value="<?php echo $fetch_igst->id;?>"><?php echo $fetch_igst->gstslab;?></option>
						<?php
					}
						?>
							</select>
						</td>
						<script type="text/javascript">
							$('#igst').css('pointer-events','none');
						</script>

   <script>
	$(document).ready(function(){


         $('#total_unit<?php echo $i;?>').on('keyup',function(){

         var a = $('#total_unit<?php echo $i;?>').val();
          var b = $('#total_pend<?php echo $i;?>').val();   
           if(a!='')
        	{

        var rate_amount = $('#rate<?php echo $i;?>').val(); 
         var tax_amount = a * rate_amount;
         $('#tax_amount<?php echo $i;?>').val(tax_amount);
         	}else{
          $('#tax_amount<?php echo $i;?>').val('');
         }                
          
      if(Number(a)>Number(b)){
        alert('Unit Raise should not grater than unit pending');
        $('#total_unit<?php echo $i;?>').val('');
        $('#cgst<?php echo $i;?>').val('');
				$('#sgst<?php echo $i;?>').val('');
				$('#igst<?php echo $i;?>').val('');
				$('#amount<?php echo $i;?>').val('');
				$('#gg<?php echo $i;?>').val('');
				$('#tax_amount<?php echo $i;?>').val('');
              }

        

        $('#cgst<?php echo $i;?>').val('');
				$('#sgst<?php echo $i;?>').val('');
				$('#igst<?php echo $i;?>').val('');
				$('#amount<?php echo $i;?>').val('');
				$('#gg<?php echo $i;?>').val('');

              });



		$('#igst<?php echo $i;?>').change(function(){
			var igst = $(this).val();
			
			if( igst != ''){
				
				$('#cgst<?php echo $i;?>').css("pointer-events","none"); 
				$('#sgst<?php echo $i;?>').css("pointer-events","none"); 
				total_unit = $('#total_unit<?php echo $i;?>').val();
				rate = $('#rate<?php echo $i;?>').val();
				$.ajax({
					url:'get_gstvalue.php',
					data:{igst_val:igst,tunit:total_unit,rate_vlu:rate},
					type:'POST',
					success:function(cat){
						var ss = $.trim(cat);
						var de = ss;
						spl = de.split("*");
						$('#gg<?php echo $i;?>').val(spl[0]);
						$('#amount<?php echo $i;?>').val(spl[1]);
					}
				});

			}
			else
			{
				$('#gg<?php echo $i;?>').val('');
		    	$('#amount<?php echo $i;?>').val(''); 
			}
			
		});
			
			
		$('#cgst<?php echo $i;?>').change(function(){
			var a = $('#cgst<?php echo $i;?>').val();
			//var b = $('#sgst<?php echo $i;?>').val();
			//alert(a);
			
			if( a != ''){
				
				$('#igst<?php echo $i;?>').css("pointer-events","none"); 
				total_unit = $('#total_unit<?php echo $i;?>').val();
				rate = $('#rate<?php echo $i;?>').val();
				cgst = $('#cgst<?php echo $i;?>').val();
				sgst = $('#sgst<?php echo $i;?>').val();
				$.ajax({
					url:'get_gstvalue.php',
					data:{cgst_val:cgst,tunit:total_unit,rate_vlu:rate},
					type:'POST',
					success:function(bat){
						var ss = $.trim(bat);
						var de = ss;
						spl = de.split("*");
						$('#gg<?php echo $i;?>').val(spl[0]);
						$('#amount<?php echo $i;?>').val(spl[1]);
						$('#sgst<?php echo $i;?>').val(spl[2]);
					}
				});
			}else{
				$('#gg<?php echo $i;?>').val('');
				$('#amount<?php echo $i;?>').val('');
				$('#sgst<?php echo $i;?>').val('');
			}

		});

	});

	
</script>
<script>
	$(document).ready(function(){
		var clnt_gst = '<?php echo $cll_gst;?>';
		var st_gst = '<?php echo $sstt_gst;?>';
		var state_frm ='<?php echo $state_frm;?>';
	    var state_to  ='<?php echo $state_to;?>';

		//alert(clnt_gst);
		var a = clnt_gst.slice(0, 2);
		var b = st_gst.slice(0, 2);
		//alert(b);
		
if((a == b) && (state_frm == state_to)){
	//alert("hello");
	$('#igst<?php echo $i;?>').css("pointer-events","none");
	$('#igst<?php echo $i;?>').val('');

$('#chcc<?php echo $i;?>').change(function(){

    	 if($(this).is(":checked")){
    	 	$(".s<?php echo $fetch->bms_supply;?>").prop('required',true);
    	 }else{
    	 	$(".s<?php echo $fetch->bms_supply;?>").prop('required',false);
    	 }
    })

	

}else if((a != b) && (state_frm == state_to)){
	//alert("hello");
	$('#igst<?php echo $i;?>').css("pointer-events","none");
	$('#igst<?php echo $i;?>').val('');

$('#chcc<?php echo $i;?>').change(function(){

    	 if($(this).is(":checked")){
    	 	$(".s<?php echo $fetch->bms_supply;?>").prop('required',true);
    	 }else{
    	 	$(".s<?php echo $fetch->bms_supply;?>").prop('required',false);
    	 }
    })

	

}else if((a != b) && (state_frm != state_to)){
	
//alert("ksfkhello");
	$('#cgst<?php echo $i;?>').css("pointer-events","none"); 
	$('#sgst<?php echo $i;?>').css("pointer-events","none"); 
	$('#cgst<?php echo $i;?>').val(''); 
	$('#sgst<?php echo $i;?>').val('');
	//$('#igst<?php echo $i;?>').val('');
	$('#chcc<?php echo $i;?>').change(function(){

    	 if($(this).is(":checked")){
    	 	$(".si<?php echo $fetch->bms_supply;?>").prop('required',true);
    	 }else{
    	 $(".si<?php echo $fetch->bms_supply;?>").prop('required',false);
    	 }
    })

	
}
	});
</script>
<?php if(isset($edit_id)){ ?>
	<script>
	$(document).ready(function(){
		var clnt_gst = '<?php echo $cll_gst;?>';
		var st_gst = '<?php echo $sstt_gst;?>';
		//alert(st_gst);
		var a = clnt_gst.slice(0, 2);
		var b = st_gst.slice(0, 2);
		//alert(b);
		
if(a == b){
	//alert("hello");
	$('#igst<?php echo $i;?>').css("pointer-events","none");
	$('#igst<?php echo $i;?>').val('');

	 //$('#chc<?php echo $i;?>').change(function(){
	 	if($('#chcc<?php echo $i;?>').is(":checked")){
	 		$(".s<?php echo $fetch->bms_supply;?>").prop('required',true);

	 		//$('#sgst<?php echo $i;?>').val('');
	 	}
	// })
	

}else if( a != b){
	
//alert("ksfkhello");
	$('#cgst<?php echo $i;?>').css("pointer-events","none"); 
	$('#sgst<?php echo $i;?>').css("pointer-events","none"); 
	$('#cgst<?php echo $i;?>').val(''); 
	$('#sgst<?php echo $i;?>').val('');
	//$('#igst<?php echo $i;?>').val('');
	if($('#chcc<?php echo $i;?>').is(":checked")){
	 		//$(".s<?php echo $fetch->bms_supply;?>").prop('required',true);

	 		$(".si<?php echo $fetch->bms_supply;?>").prop('required',true);
	 	}
	
}

	});
</script>

	<?php } ?>


						<td>
							<select class="form-control s<?php echo $fetch->bms_supply;?>" name="cgst<?php echo $fetch->bms_supply;?>" id="cgst<?php echo $i;?>">
								<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.cgst =z.id AND y.bms_id = '$fetch->id'");
												$fetch_updt = mysqli_fetch_object($sql_udpt);
													if(mysqli_num_rows($sql_udpt) > 0){
													echo '<option value="'. $fetch_updt->cgst . '">' . $fetch_updt->gstslab .'</option>';
												}
											}
											?>
								<option value="">SELECT CGST</option>
								<?php
						$sql_cgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output'";
						$res1 = mysqli_query($con,$sql_cgst);
						while($fetch_cgst = mysqli_fetch_object($res1)) {?>
							<option value="<?php echo $fetch_cgst->id;?>"><?php echo $fetch_cgst->gstslab;?></option>
						<?php
					}
						?>
							</select>
						</td>
						<td>
							<select class="form-control s<?php echo $fetch->bms_supply;?>" name="sgst<?php echo $fetch->bms_supply;?>" id="sgst<?php echo $i;?>">
								<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.sgst =z.id AND y.bms_id = '$fetch->id'");
												$fetch_updt = mysqli_fetch_object($sql_udpt);
													if(mysqli_num_rows($sql_udpt) > 0){
													echo '<option value="'. $fetch_updt->sgst . '">' . $fetch_updt->gstslab .'</option>';
												}
											}
											?>
								<option value="">SELECT SGST</option>
								<?php
						$sql_sgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output'";
						$res2 = mysqli_query($con,$sql_sgst);
						while($fetch_sgst = mysqli_fetch_object($res2)) {?>
							<option value="<?php echo $fetch_sgst->id;?>"><?php echo $fetch_sgst->gstslab;?></option>
						<?php
					}
						?>
							</select>
						</td>
						<td><input type="text" name="gst_val<?php echo $fetch->bms_supply;?>" id="gg<?php echo $i;?>" class="form-control"  readonly value="<?php if(isset($edit_id)){ $sql_udpt = mysqli_query($con,"SELECT x.*,y.* FROM prj_billprint x,prj_amt_details y WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.bms_id = '$fetch->id'");$fetch_updt = mysqli_fetch_object($sql_udpt);echo $fetch_updt->gst_val;}?>"></td>

						<td><input type="text" name="amount<?php echo $fetch->bms_supply;?>" id="amount<?php echo $i;?>" class="form-control" readonly value="<?php if(isset($edit_id)){ $sql_udpt = mysqli_query($con,"SELECT x.*,y.* FROM prj_billprint x,prj_amt_details y WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.bms_id = '$fetch->id'");$fetch_updt = mysqli_fetch_object($sql_udpt);echo $fetch_updt->amount;}?>"></td>
						
						
					</tr>
				<?php $i++;} ?>
				</tbody>
						
			</table>
				
<?php
} 
?>
  <script>
        function isNumberKey(evt)
            {

          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
         }
        </script>
