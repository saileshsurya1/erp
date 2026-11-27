<?php require_once('../config.php'); 
error_reporting(0);

?>

<?php
if(isset($_REQUEST['bill_typeid']) == '3')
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
		<tr> 			<th>

							SL.NO
							<!-- <input type="checkbox" name="chk" id="chk" class="chcl"> -->
						</th>	
						<th>dist</th>
						<th>block</th>
						<th>gp</th>
						<th>village</th>
						<th>habitate</th>
						<th>TOTAL UNIT</th>
						<th style="width:8%;">PENDING UNIT</th>
						<th>Value</th>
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
					$sql = "SELECT x.*,d.distname,d.id AS distid,b.blockname,b.id AS blockid,g.gpname,g.id AS gpid,v.villagename,v.id AS vllgid FROM prj_trial x,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE x.dist=d.id AND x.block=b.id AND x.gp=g.id AND x.village=v.id AND x.prj_id='$prj_id' AND x.sp_id='$sub_prj_id' GROUP BY x.habitate";
						$result = mysqli_query($con,$sql);
					while($fetch = mysqli_fetch_object($result)){ 
						if(isset($edit_id)){
							$sql_tt = mysqli_query($con,"SELECT y.* FROM prj_billprint x,prj_amt_trial_details y WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=y.unique_id AND y.habitate='$fetch->habitate' AND x.id='$edit_id'");
						//echo"SELECT y.* FROM prj_billprint x,prj_amt_trial_details y WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=y.unique_id AND y.habitate='$fch->habitate' AND x.id='$edit_id'";
						$fch = mysqli_fetch_object($sql_tt);
						if(isset($fch->habitate)){
					
						?>

					<tr>
						<td>
							<?php echo $i;?>
							<input type="checkbox" name="chk_cnt[]" id="chk_cntr<?php echo $i;?>" class="chcl" value="<?php echo $fch->habitate;?>" <?php if(isset($edit_id)){if($fetch->habitate == $fch->habitate){ echo "checked";}}?>>
							<input type="hidden" name="sl_no<?php echo $fch->habitate;?>"  id="sl_no<?php echo $i;?>"value="<?php echo $i;?>">
						</td>
						<td><?php echo $fch->dist;?>
							<input type="hidden" name="dist<?php echo $fch->habitate;?>"  id="dist<?php echo $i;?>"value="<?php echo $fch->dist;?>">
						</td>
						<td><?php echo $fch->block;?>
							<input type="hidden" name="block<?php echo $fch->habitate;?>" id="block<?php echo $i;?>" value="<?php echo $fch->block;?>">
						</td>
						<td>
							<?php echo $fch->gp;?>
							<input type="hidden" name="gp<?php echo $fch->habitate;?>" id="gp<?php echo $i;?>" value="<?php echo $fch->gp;?>">
						</td>
						<td>
							<?php echo $fch->village;?>
							<input type="hidden" name="village<?php echo $fch->habitate;?>" id="village<?php echo $i;?>" value="<?php echo $fch->village;?>">
						</td>
						<td>
							<?php echo $fch->habitate;?>
							<input type="hidden" name="habitate<?php echo $fch->habitate;?>" id="habitate<?php echo $i;?>" value="<?php echo $fch->habitate;?>">
						</td>
						<td>
							
							<?php
                            $sql_cct = mysqli_query($con,"SELECT SUM(cc) AS sm_cct,SUM(given_unit) AS sm_ut,cp FROM prj_add_trial_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND habitate='$fch->habitate'");
                           // echo"SELECT SUM(cc) AS sm_cct,SUM(given_unit) AS sm_ut,cp FROM prj_add_trial_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND habitate='$fetch->habitate'";
                           $fetch_cct = mysqli_fetch_object($sql_cct);
                          echo $csvn = $fetch_cct->sm_cct;?>

						</td>
						<td> 
							<?php
                           //  $sql_cct = mysqli_query($con,"SELECT SUM(cc) AS sm_cct,SUM(given_unit) AS sm_ut,cp FROM prj_add_trial_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND habitate='$fch->habitate'");
                           // // echo"SELECT SUM(cc) AS sm_cct,SUM(given_unit) AS sm_ut,cp FROM prj_add_trial_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND habitate='$fch->habitate'";
                           // $fch_cct = mysqli_fetch_object($sql_cct);
                           // echo $fch_cct->sm_cct;
                           	$sql_fetch_bill_unit = mysqli_query($con,"SELECT SUM(x.total_unit) AS sum_billunit FROM prj_amt_trial_details x,prj_billprint y WHERE x.habitate='$fch->habitate'  AND x.unique_id=y.unique_id AND y.first_approve_status !='4' AND y.second_approve_status !='4'");
                           	$fetch_bill_unit = mysqli_fetch_object($sql_fetch_bill_unit);
                           	$bill_unt = $fetch_bill_unit->sum_billunit;
                           echo	$pend_unit= $csvn-$bill_unt;
                       
                            ?>  

							<input type="hidden" name="total_pend<?php echo $fch->habitate;?>" id="total_pend<?php echo $i;?>" value="<?php echo $pend_unit;?>">
						</td>
						<!-- <td>
							<?php if(isset($edit_id)){ echo "HELLO"; } ?>

							
						</td> -->
						<td>
						<?php
							echo $fch->rate;
							?>
						<input type="text" name="rate<?php echo $fch->habitate;?>" id="rate<?php echo $i;?>" class="form-control" value="<?php echo $fch->rate;?>">
						</td>
						<td>



							 <input type="text" name="total_unit<?php echo $fch->habitate;?>" id="total_unit<?php echo $i;?>" value="<?=$fch->total_unit?>" class="form-control" onkeypress="return isNumberKey(event)" readonly>

						</td>
						<td>
							
							<?php echo  $get_taxamount = $fch->total_unit*$fch->rate;?>
						</td>
						
						<td>
							<select class="form-control si<?php echo $fch->habitate;?>" name="igst<?php echo $fch->habitate;?>" id="igst<?php echo $i;?>">
									<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_trial_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.igst =z.id AND y.habitate = '$fch->habitate'");

												$fch_updt = mysqli_fetch_object($sql_udpt);
												if(mysqli_num_rows($sql_udpt) > 0){		
													echo '<option value="'. $fch_updt->igst . '">' . $fch_updt->gstslab .'</option>';
												}
											}
											?>
								<option value="">SELECT IGST</option>
								<?php
						$sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";
						$res = mysqli_query($con,$sql_igst);
						while ($fch_igst = mysqli_fetch_object($res)) {?>
							<option value="<?php echo $fch_igst->id;?>"><?php echo $fch_igst->gstslab;?></option>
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

			}else{

					
					$('#gg<?php echo $i;?>').val('');
			    	$('#amount<?php echo $i;?>').val(''); 
			}
			
		});
			
			
		$('#cgst<?php echo $i;?>,#sgst<?php echo $i;?>').change(function(){
			var a = $('#cgst<?php echo $i;?>').val();
			var b = $('#sgst<?php echo $i;?>').val();
			//alert(a);
			
			if( a != '' && b != ''){
				
				$('#igst<?php echo $i;?>').css("pointer-events","none"); 
				total_unit = $('#total_unit<?php echo $i;?>').val();
				rate = $('#rate<?php echo $i;?>').val();
				cgst = $('#cgst<?php echo $i;?>').val();
				sgst = $('#sgst<?php echo $i;?>').val();
				$.ajax({
					url:'get_gstvalue.php',
					data:{cgst_val:cgst,sgst_val:sgst,tunit:total_unit,rate_vlu:rate},
					type:'POST',
					success:function(bat){
						var ss = $.trim(bat);
						var de = ss;
						spl = de.split("*");
						$('#gg<?php echo $i;?>').val(spl[0]);
						$('#amount<?php echo $i;?>').val(spl[1]);
					}
				});
			}else{
				$('#gg<?php echo $i;?>').val('');
				$('#amount<?php echo $i;?>').val('');
			}

		});

	});

	
</script>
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
	 	if($('#chk_cntr<?php echo $i;?>').is(":checked")){
	 		$(".s<?php echo $fetch->habitate;?>").prop('required',true);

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
	if($('#chk_cntr<?php echo $i;?>').is(":checked")){
	 		//$(".s<?php echo $fetch->habitate;?>").prop('required',true);

	 		$(".si<?php echo $fetch->habitate;?>").prop('required',true);
	 	}
	
}

	});
</script>
						<td>
							<select class="form-control s<?php echo $fch->habitate;?>" name="cgst<?php echo $fch->habitate;?>" id="cgst<?php echo $i;?>">
								<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_trial_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.cgst =z.id AND y.habitate = '$fch->habitate'");
												//echo "SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_trial_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.cgst =z.id AND y.habitate = '$fch->habitate'";
												$fch_updt = mysqli_fetch_object($sql_udpt);
														if(mysqli_num_rows($sql_udpt) > 0){
													echo '<option value="'. $fch_updt->cgst . '">' . $fch_updt->gstslab .'</option>';
												}
												
											}
											?>
								<option value="">SELECT CGST</option>
								<?php
						$sql_cgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output'";
						$res1 = mysqli_query($con,$sql_cgst);
						while($fch_cgst = mysqli_fetch_object($res1)) {?>
							<option value="<?php echo $fch_cgst->id;?>"><?php echo $fch_cgst->gstslab;?></option>
						<?php
					}
						?>
							</select>
						</td>
						<td>
							<select class="form-control s<?php echo $fch->habitate;?>" name="sgst<?php echo $fch->habitate;?>" id="sgst<?php echo $i;?>">
								<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_trial_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.sgst =z.id AND y.habitate = '$fch->habitate'");
												$fch_updt = mysqli_fetch_object($sql_udpt);
													if(mysqli_num_rows($sql_udpt) > 0){
													echo '<option value="'. $fch_updt->sgst . '">' . $fch_updt->gstslab .'</option>';
												}
												
											}
											?>
								<option value="">SELECT SGST</option>
								<?php
						$sql_sgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output'";
						$res2 = mysqli_query($con,$sql_sgst);
						while($fch_sgst = mysqli_fetch_object($res2)) {?>
							<option value="<?php echo $fch_sgst->id;?>"><?php echo $fch_sgst->gstslab;?></option>
						<?php
				        	}
						?>
							</select>
						</td>
						<td><input type="text" name="gst_val<?php echo $fch->habitate;?>" id="gg<?php echo $i;?>" class="form-control"  readonly value="<?php if(isset($edit_id)){ $sql_udpt = mysqli_query($con,"SELECT x.*,y.* FROM prj_billprint x,prj_amt_trial_details y WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.habitate = '$fch->habitate'");$fch_updt = mysqli_fetch_object($sql_udpt);echo $fch_updt->gst_val;}?>"></td>

						<td><input type="text" name="amount<?php echo $fch->habitate;?>" id="amount<?php echo $i;?>" class="form-control" readonly value="<?php if(isset($edit_id)){ $sql_udpt = mysqli_query($con,"SELECT x.*,y.* FROM prj_billprint x,prj_amt_trial_details y WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.habitate = '$fch->habitate'");$fch_updt = mysqli_fetch_object($sql_udpt);echo $fch_updt->amount;}?>"></td>
						
						
					</tr>

				<?php 
				}} else{ ?>

						<tr>
						<td>
							<?php echo $i;?>
							<input type="checkbox" name="chk_cnt[]" id="chk_cnt<?php echo $i;?>" class="chcl" value="<?php echo $fetch->habitate;?>">
							<input type="hidden" name="sl_no<?php echo $fetch->habitate;?>"  id="sl_no<?php echo $i;?>"value="<?php echo $i;?>">
						</td>
						<td><?php echo $fetch->distname;?>
							<input type="hidden" name="dist<?php echo $fetch->habitate;?>"  id="dist<?php echo $i;?>"value="<?php echo $fetch->distid;?>">
						</td>
						<td><?php echo $fetch->blockname;?>
							<input type="hidden" name="block<?php echo $fetch->habitate;?>" id="block<?php echo $i;?>" value="<?php echo $fetch->blockid;?>">
						</td>
						<td>
							<?php echo $fetch->gpname;?>
							<input type="hidden" name="gp<?php echo $fetch->habitate;?>" id="gp<?php echo $i;?>" value="<?php echo $fetch->gpid;?>">
						</td>
						<td>
							<?php echo $fetch->villagename;?>
							<input type="hidden" name="village<?php echo $fetch->habitate;?>" id="village<?php echo $i;?>" value="<?php echo $fetch->vllgid;?>">
						</td>
						<td>
							<?php echo $fetch->habitate;?>
							<input type="hidden" name="habitate<?php echo $fetch->habitate;?>" id="habitate<?php echo $i;?>" value="<?php echo $fetch->habitate;?>">
						</td>
						<td>
							<?php
                            $sql_cct = mysqli_query($con,"SELECT SUM(cc) AS sm_cct,SUM(given_unit) AS sm_ut,cp FROM prj_add_trial_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND habitate='$fetch->habitate'");
                           // echo"SELECT SUM(cc) AS sm_cct,SUM(given_unit) AS sm_ut,cp FROM prj_add_trial_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND habitate='$fetch->habitate'";
                           $fetch_cct = mysqli_fetch_object($sql_cct);
                          echo $csvn = $fetch_cct->sm_cct;?>
                      

						</td>
						<td> 
							<?php
                            $sql_cct = mysqli_query($con,"SELECT SUM(cc) AS sm_cct,SUM(given_unit) AS sm_ut,cp FROM prj_add_trial_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND habitate='$fetch->habitate'");
                           // echo"SELECT SUM(cc) AS sm_cct,SUM(given_unit) AS sm_ut,cp FROM prj_add_trial_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND habitate='$fetch->habitate'";
                           $fetch_cct = mysqli_fetch_object($sql_cct);
                           $csvn = $fetch_cct->sm_cct;
                            $sql_fetch_bill_unit = mysqli_query($con,"SELECT SUM(x.total_unit) AS sum_billunit FROM prj_amt_trial_details x,prj_billprint y WHERE x.habitate='$fetch->habitate'  AND x.unique_id=y.unique_id AND y.first_approve_status !='4' AND y.second_approve_status !='4'");
                           //echo"SELECT SUM(bill_unit) AS sum_billunit,total_site FROM prj_billprint_request WHERE bms_id='$fetch->id' AND habitate='$fetch_bms->habitate_name'";
                           //echo $csvn;
							$fetch_bill_unit = mysqli_fetch_object($sql_fetch_bill_unit);

							if(isset($fetch_bill_unit->sum_billunit)){

								$bill_unt = $fetch_bill_unit->sum_billunit;
							}else{
								$bill_unt = '0';
							}
							if(isset($csvn)){

								$csvn1 = $csvn;
							}else{
								$csvn1 = '0';

							}
							if($bill_unt != ''){
								$pending_unit = $csvn1 - $bill_unt;
							echo $pending_unit;
							 }else{
						 	$pending_unit = '';
							 }
							
                   

                            ?>  
							<input type="hidden" name="total_pend<?php echo $fetch->habitate;?>" id="total_pend<?php echo $i;?>" value="<?php echo $pending_unit;?>">
						</td>
						<!-- <td>
							<?php if(isset($edit_id)){ echo "HELLO"; } ?>

							
						</td> -->
						<td>
						<?php
							
							echo $fetch->value;
							
							?>
						<input type="hidden" name="rate<?php echo $fetch->habitate;?>" id="rate<?php echo $i;?>" value="<?php echo $fetch->value;?>">
						</td>
						<td><input type="text" name="total_unit<?php echo $fetch->habitate;?>" id="total_unit<?php echo $i;?>" value="" class="form-control" onkeypress="return isNumberKey(event)"></td>
						<td>
							
							<input type="text" class="form-control" name="tax_amount<?php echo $fetch->habitate;?>" id="tax_amount<?php echo $i;?>" value="" readonly>
						</td>
						<td>
							<select class="form-control si<?php echo $fetch->habitate;?>" name="igst<?php echo $fetch->habitate;?>" id="igst<?php echo $i;?>">
									<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_trial_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.igst =z.id AND y.habitate = '$fetch->habitate'");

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

			}else{

					
					$('#gg<?php echo $i;?>').val('');
			    	$('#amount<?php echo $i;?>').val(''); 
			}
			
		});
			
			
		$('#cgst<?php echo $i;?>,#sgst<?php echo $i;?>').change(function(){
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
		//alert(st_gst);
		var a = clnt_gst.slice(0, 2);
		var b = st_gst.slice(0, 2);
		//alert(b);
if((a == b) && (state_frm == state_to)){
	//alert("hello");
	$('#igst<?php echo $i;?>').css("pointer-events","none");
	$('#igst<?php echo $i;?>').val('');

$('#chk_cnt<?php echo $i;?>').change(function(){

    	 if($(this).is(":checked")){
    	 	$(".s<?php echo $fetch->habitate;?>").prop('required',true);
    	 }else{
    	 	$(".s<?php echo $fetch->habitate;?>").prop('required',false);	
    	 }
    })

	

}else if((a != b) && (state_frm == state_to)){
	//alert("hello");
	$('#igst<?php echo $i;?>').css("pointer-events","none");
	$('#igst<?php echo $i;?>').val('');

$('#chk_cnt<?php echo $i;?>').change(function(){

    	 if($(this).is(":checked")){
    	 	$(".s<?php echo $fetch->habitate;?>").prop('required',true);
    	 }else{
    	 	$(".s<?php echo $fetch->habitate;?>").prop('required',false);	
    	 }
    })

	

}else if((a != b) && (state_frm != state_to)){
	
//alert("ksfkhello");
	$('#cgst<?php echo $i;?>').css("pointer-events","none"); 
	$('#sgst<?php echo $i;?>').css("pointer-events","none"); 
	$('#cgst<?php echo $i;?>').val(''); 
	$('#sgst<?php echo $i;?>').val('');
	//$('#igst<?php echo $i;?>').val('');
	$('#chk_cnt<?php echo $i;?>').change(function(){

    	 if($(this).is(":checked")){
    	 	$(".si<?php echo $fetch->habitate;?>").prop('required',true);
    	 }else{
    	 	$(".s<?php echo $fetch->habitate;?>").prop('required',false);	
    	 }
    })

	
}

	});
</script>


						<td>
							<select class="form-control s<?php echo $fetch->habitate;?>" name="cgst<?php echo $fetch->habitate;?>" id="cgst<?php echo $i;?>">
								<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_trial_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.cgst =z.id AND y.habitate = '$fetch->habitate'");
												//echo "SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_trial_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.cgst =z.id AND y.habitate = '$fetch->habitate'";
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
							<select class="form-control s<?php echo $fetch->habitate;?>" name="sgst<?php echo $fetch->habitate;?>" id="sgst<?php echo $i;?>">
								<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_trial_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.sgst =z.id AND y.habitate = '$fetch->habitate'");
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
						<td><input type="text" name="gst_val<?php echo $fetch->habitate;?>" id="gg<?php echo $i;?>" class="form-control"  readonly value="<?php if(isset($edit_id)){ $sql_udpt = mysqli_query($con,"SELECT x.*,y.* FROM prj_billprint x,prj_amt_trial_details y WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.habitate = '$fetch->habitate'");$fetch_updt = mysqli_fetch_object($sql_udpt);echo $fetch_updt->gst_val;}?>"></td>

						<td><input type="text" name="amount<?php echo $fetch->habitate;?>" id="amount<?php echo $i;?>" class="form-control" readonly value="<?php if(isset($edit_id)){ $sql_udpt = mysqli_query($con,"SELECT x.*,y.* FROM prj_billprint x,prj_amt_trial_details y WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.habitate = '$fetch->habitate'");$fetch_updt = mysqli_fetch_object($sql_udpt);echo $fetch_updt->amount;}?>"></td>
						
						
					</tr>
				<?php 
			} 

				$i++;} ?>
				</tbody>
						
			</table>
			<script>
	    $(document).ready(function() {
		

	      $('#chk').click(function() {
	        $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
	      });
	    });
	</script>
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

				
<?php
} 
?>
