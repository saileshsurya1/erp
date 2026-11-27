<?php require_once('../config.php'); ?>

<?php
if(isset($_REQUEST['bill_typeid']) == '1')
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


		<table class="table table-striped" id="df">
		<thead>
		<tr> 				
						<th>BILLING MS</th>
						<th>PRODUCT DESCRIPTION</th>
						<th>TOTAL UNIT</th>
						<th>RATE</th>
						<th>IGST</th>
						<th>CGST</th>
						<th>SGST</th>
						<th>GST VALUE</th>
						<th>AMOUNT</th>
						<th>DETAILS</th>
						
					</tr> 
				</thead> 
				<tbody>
					<?php
					$i = 1;

					$sql = "SELECT x.*,y.bms_work, y.bms_work_desc,y.id FROM prj_manpower_tow x,prj_bms_work_mstr y WHERE x.project_id='$prj_id' AND x.unique_id=y.unique_id";
						$result = mysqli_query($con,$sql);
					while($fetch = mysqli_fetch_object($result)){ 
						if(isset($edit_id)){
						$sql_tt = mysqli_query($con,"SELECT y.* FROM prj_billprint x,prj_amt_details y WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=y.unique_id AND y.bms_id='$fetch->id' AND x.id='$edit_id'");
						//echo "SELECT y.* FROM prj_billprint x,prj_amt_details y WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=y.unique_id AND y.bms_id='$fetch->id' AND x.id='$edit_id'";
						$fch = mysqli_fetch_object($sql_tt);
						if(isset($fch->bms_id)){
						?>
						<tr>
						<td>
							<input type="checkbox" name="chkc[]" id="chc<?php echo $i; ?>" class="chcl" value="<?php echo $fetch->bms_work;?>" <?php if($fetch->id == $fch->bms_id){ echo"checked";}?>>
							<?php echo $fetch->bms_work;?>
							<input type="hidden" name="bms_id<?php echo $fetch->bms_work;?>" value="<?php echo $fetch->id;?>">
						</td>
						<td><?php echo $fch->bms_desc;?>
							<input type="hidden" name="bms_desc<?php echo $fetch->bms_work;?>" id="bms_desc<?php echo $i;?>" value="<?php echo  $fch->bms_desc;?>">
						</td>
						<td> 
							<?php
							$result1 = mysqli_query($con,"SELECT x.work_vlu,x.comission_basic FROM prj_bms_work_valuation x,prj_bms_valuation y WHERE x.bms_work_id = '$fch->bms_id' AND y.project_id='$prj_id' AND y.subprj_id='$sub_prj_id' AND y.unique_id=x.unique_id");
							$count = mysqli_num_rows($result1);
							$fetch_work = mysqli_fetch_object($result1);
							
							?>
							<input type="text" name="total_unit<?php echo $fetch->bms_work;?>" id="total_unit<?php echo $i;?>" class="form-control" readonly value="<?php if(isset($edit_id)){ $sql_u = mysqli_query($con,"SELECT y.total_unit FROM prj_billprint x,prj_amt_details y WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=y.unique_id AND y.bms_id='$fch->bms_id' AND x.id='$edit_id'");$fetch_u = mysqli_fetch_object($sql_u);echo $fetch_u->total_unit;}?>">

						</td>
						
						<td>
						<?php
						echo $fetch_work->comission_basic; 
						?>
						<input type="hidden" name="rate<?php echo $fetch->bms_work;?>" id="rate<?php echo $i;?>" value="<?php echo $fetch_work->comission_basic;?>">
						</td>
						<td>
							<select class="form-control si<?php echo $fetch->bms_work;?>" name="igst<?php echo $fetch->bms_work;?>" id="igst<?php echo $i;?>">
									<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.igst =z.id AND y.bms_id = '$fch->bms_id'");
												echo"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.igst =z.id AND y.bms_id = '$fch->bms_id'";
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
	 	if($('#chc<?php echo $i;?>').is(":checked")){
	 		$(".s<?php echo $fetch->bms_work;?>").prop('required',true);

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
	if($('#chc<?php echo $i;?>').is(":checked")){
	 		//$(".s<?php echo $fetch->bms_work;?>").prop('required',true);

	 		$(".si<?php echo $fetch->bms_work;?>").prop('required',true);
	 	}
	
}

	});
</script>


						<td>
							<select class="form-control s<?php echo $fetch->bms_work;?>" name="cgst<?php echo $fetch->bms_work;?>" id="cgst<?php echo $i;?>">
								<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.cgst =z.id AND y.bms_id = '$fch->bms_id'");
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
							<select class="form-control s<?php echo $fetch->bms_work;?>" name="sgst<?php echo $fetch->bms_work;?>" id="sgst<?php echo $i;?>">
								<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.sgst =z.id AND y.bms_id = '$fch->bms_id'");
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
						<td><input type="text" name="gst_val<?php echo $fetch->bms_work;?>" id="gg<?php echo $i;?>" class="form-control"  readonly value="<?php if(isset($edit_id)){ $sql_udpt = mysqli_query($con,"SELECT x.*,y.* FROM prj_billprint x,prj_amt_details y WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.bms_id = '$fch->bms_id'");$fetch_updt = mysqli_fetch_object($sql_udpt);echo $fetch_updt->gst_val;}?>"></td>

						<td><input type="text" name="amount<?php echo $fetch->bms_work;?>" id="amount<?php echo $i;?>" class="form-control" readonly value="<?php if(isset($edit_id)){ $sql_udpt = mysqli_query($con,"SELECT x.*,y.* FROM prj_billprint x,prj_amt_details y WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.bms_id = '$fch->bms_id'");$fetch_updt = mysqli_fetch_object($sql_udpt);echo $fetch_updt->amount;}?>"></td>
						
						<!-- <td><input type="button" name="add[]" id="add<?php echo $i;?>" class="btn btn-primary" value="DETAILS"></td> -->
						<script>
				
					$(document).ready(function(){
						$('#showdetail<?php echo $i;?>').hide();
						$('#add<?php echo $i;?>').click(function(){
							$('#showdetail<?php echo $i;?>').slideToggle('2000');
							

						});
					});
						</script>
						<tr>
							<td colspan="12">
							<table class="table table-striped" id="showdetail<?php echo $i;?>" border='5' style="border-color:#0088BF;">
								
									<thead>
										<tr>
											<th>SLNO</th>
											<th>DISTRICT</th>
											<th>BLOCK</th>
											<th>GP</th>
											<th>VILLAGE</th>
											<th>HABITAT</th>
											<th>BILL MILST</th>
											<th>TOTAL SITE</th>
											<th>BILL UNIT</th>
											<th>BILL PENDING</th>
											<th>WC DATE</th>
											<th>VALUE</th>
										</tr>
									</thead>
									<tbody>
				<?php
				

                    $result2 = mysqli_query($con,"SELECT x.*,d.distname,d.id AS distid,b.blockname,b.id AS blockid,g.gpname,g.id AS gpid,v.villagename,v.id AS vllgid,j.bms_work FROM prj_bill_conversion x,prj_district d,prj_block b,prj_gpanchayat g,prj_village v,prj_bms_work_mstr j WHERE x.bms_id = '$fch->bms_id' AND  x.project_id='$prj_id ' AND x.sp_id='$sub_prj_id' AND x.dist_id=d.id AND x.block_id=b.id AND x.gp_id=g.id AND x.vllg_id=v.id AND j.id=x.bms_id GROUP BY x.habitate_name");

                      $z=1;
                    while($fetch_bms = mysqli_fetch_object($result2)){
										?>
										<tr>
					  <td>
					  	<input type="checkbox" name="check[]" id="check<?php echo $i.$z; ?>" class="chk<?php echo $i; ?>" value="<?php echo $fch->bms_id.$z;?>">

					  	<?php echo $z;?>
                                   </td>

                            <td><?php echo $fetch_bms->distname;?>
                              <input type="hidden" name="distid<?php echo $fch->bms_id.$z;?>" value="<?php echo $fetch_bms->distid;?>">
                            </td>
                            <td><?php echo $fetch_bms->blockname;?>
                              <input type="hidden" name="blockid<?php echo $fch->bms_id.$z;?>" value="<?php echo $fetch_bms->blockid;?>">
                            </td>
                            <td><?php echo $fetch_bms->gpname;?>
                              <input type="hidden" name="gpid<?php echo $fch->bms_id.$z;?>" value="<?php echo $fetch_bms->gpid;?>">
                            </td>
                            <td><?php echo $fetch_bms->villagename;?>
                                <input type="hidden" name="vllgid<?php echo $fch->bms_id.$z;?>" value="<?php echo $fetch_bms->vllgid;?>">
                            </td>
                            <td><?php echo $fetch_bms->habitate_name;?>
                              <input type="hidden" name="habitname<?php echo $fch->bms_id.$z;?>" value="<?php echo $fetch_bms->habitate_name;?>">
                            </td>
                            <td><?php echo $fetch->bms_work;?>
                              <input type="hidden" name="bmsid<?php echo $fch->bms_id.$z;?>" value="<?php echo $fch->bms_id;?>">
                            </td>
                            <td><?php echo $fetch_bms->qty;?>
                              <input type="hidden" name="quantity<?php echo $fch->bms_id.$z;?>" value="<?php echo $fetch_bms->qty;?>" id="qnty<?php echo $fch->bms_id.$z;?>">
                            </td>
                            <td>
                            	<input type="text" name="bill_unit<?php echo $fch->bms_id.$z;?>" class="form-control bu<?php echo $fch->bms_id;?>" style="width:50px;" id="biu<?php echo $fch->bms_id.$z;?>">

                            	<?php
                            		$add_cnv = mysqli_query($con,"SELECT SUM(cc) as cnv_cmp FROM prj_add_conversion WHERE bms_id = '$fch->bms_id' AND project_id='$prj_id ' AND subproject_id ='$sub_prj_id' AND habitate = '$fetch_bms->habitate_name'");
                            		$ft_cnv = mysqli_fetch_object($add_cnv);
                            		$csvn = $ft_cnv->cnv_cmp; ?>

                            		<input type="hidden" name="cnv_unit<?php echo $fch->bms_id.$z;?>" class="form-control cu<?php echo $fch->bms_id;?>" style="width:50px;" id="ciu<?php echo $fch->bms_id.$z;?>" value="<?php echo $ft_cnv->cnv_cmp; ?>">
                            	
                            </td>
                            
                            <td>
                            <?php
                           
                           $sql_fetch_bill_unit = mysqli_query($con,"SELECT SUM(x.bill_unit) AS sum_billunit,total_site FROM prj_billprint_request x,prj_billprint y WHERE x.bms_id='$fetch->id' AND x.habitate='$fetch_bms->habitate_name' AND x.unique_id=y.unique_id AND y.first_approve_status !='4' AND y.second_approve_status !='4'");
                          // echo"SELECT SUM(bill_unit) AS sum_billunit,x.total_site FROM prj_billprint_request x,prj_billprint y WHERE x.bms_id='$fch->bms_id' AND x.habitate='$fetch_bms->habitate_name' AND x.unique_id=y.unique_id AND y.first_approve_status!='4' OR y.second_approve_status !='4'";
                           //echo"SELECT SUM(bill_unit) AS sum_billunit,total_site FROM prj_billprint_request WHERE bms_id='$fch->bms_id' AND habitate='$fetch_bms->habitate_name'";
							$fetch_bill_unit = mysqli_fetch_object($sql_fetch_bill_unit);

							if(isset($fetch_bill_unit->sum_billunit)){

								$bill_unt = $fetch_bill_unit->sum_billunit;
								//echo $bill_unt;
							}else{
								$bill_unt = '0';
								//echo $bill_unt;
							}
							if(isset($csvn)){

								$csvn1 = $csvn;
							}else{
								$csvn1 = '0';

							}
							$pending_unit = $csvn1 - $bill_unt;
							echo $pending_unit;
							
                            ?>
                            <input type="hidden" name="pending_unit" id="pnding_unt<?php echo $fch->bms_id.$z;?>" value="<?php echo $pending_unit;?>">
                            <!--  <input type="text" name="unt_raised" id="unt_raised<?php //echo $fch->bms_id.$z;?>" value="<?php //echo $bill_unt;?>"> -->
                            </td>
                            <td>
                              <?php echo $fetch_bms->complete_date;?>
                              <input type="hidden" name="complete_date<?php echo $fch->bms_id.$z;?>" value="<?php echo $fetch_bms->complete_date;?>">
                            </td>
                            <td>
                              <?php
                              echo $fetch_bms->work_val;
                              ?>
                              <input type="hidden" name="work_val<?php echo $fch->bms_id.$z;?>" value="<?php echo $fetch_bms->work_val;?>">
                           
                            </td>
                        
										</tr>
<script>
	$(document).ready(function(){
		
    	$('#biu<?php echo $fch->bms_id.$z;?>').prop("readonly",true);
         $("#check<?php echo $i.$z;?>").change(function() {
         	//var unt_rse = $('#unt_raised<?php echo $fch->bms_id.$z;?>').val();
         	var pend = $('#pnding_unt<?php echo $fch->bms_id.$z;?>').val();
		if($(this).is(":checked")){
			//alert($(this).val());
			$('#biu<?php echo $fch->bms_id.$z;?>').prop("readonly",false);
		}else{
			$('#biu<?php echo $fch->bms_id.$z;?>').prop("readonly",true);
			var nqt = $('#biu<?php echo $fch->bms_id.$z;?>').val();

			var ttlv = $('#total_unit<?php echo $i;?>').val();

			var minv = ttlv-nqt;
			$('#total_unit<?php echo $i;?>').val(minv);
			$('#biu<?php echo $fch->bms_id.$z;?>').val('');

		}

 		 if(pend == '0'){
      		$('#biu<?php echo $fch->bms_id.$z;?>').prop("disabled",true);
      	}

       	});	

        $('#biu<?php echo $fch->bms_id.$z;?>').keyup(function(){
        	var unt = $('#biu<?php echo $fch->bms_id.$z;?>').val();
        	var pndg = $('#pnding_unt<?php echo $fch->bms_id.$z;?>').val();
        	pndg1 = parseInt(pndg);
        	unt1 = parseInt(unt);
        	var qnty = $('#ciu<?php echo $fch->bms_id.$z;?>').val();
        	qnty1 = parseInt(qnty);
        	if(unt1 > qnty1){
        		alert("Unit Cannot be Grater than quantity");
        		$('#biu<?php echo $fch->bms_id.$z;?>').val('');

        	}else if(unt1 > pndg1){
        		alert("Unit Cannot be Grater than Bill Pending");
        		$('#biu<?php echo $fch->bms_id.$z;?>').val('');
        	}
        }); 
		
	});
</script>

<script>
                            	$(document).ready(function(){
                            		//gguygugugu
                            		$('#biu<?php echo $fch->bms_id.$z;?>').keyup(function(){
                            			var total = 0;
                            			$('.bu<?php echo $fch->bms_id;?>').each(function(){

                            				 if($(this).val()!="")
         										{

                            				var sum = $(this).val();
                            				total += parseInt(sum);
                            				$('#total_unit<?php echo $i;?>').val(total);
                            				//alert('#total_unit<?php //echo $i;?>');
                            			}
                            			});
                            			$('#total_unit<?php echo $i;?>').val(total);

                            		});
                            	});
                            </script>
									<?php $z++;} ?>
									<!-- <tr>
										<td colspan="10">
											<input type="submit" name="allsubmit" value="SUBMIT" class="btn btn-warning" id="gggg" style="float: right;">	
										</td>
									</tr> -->
									</tbody>
									
								</table>

									</td>
						</tr>
						
					</tr>
						
					<?php } } else {

						?>


					<tr>
						<td>
							<input type="checkbox" name="chkc[]" id="chcc<?php echo $i; ?>" class="chcl" value="<?php echo $fetch->bms_work;?>">
							<?php echo $fetch->bms_work;?>
							<input type="hidden" name="bms_id<?php echo $fetch->bms_work;?>" value="<?php echo $fetch->id;?>">
						</td>
						<td><?php echo $fetch->bms_work_desc;?>
							<input type="hidden" name="bms_desc<?php echo $fetch->bms_work;?>" id="bms_desc<?php echo $i;?>" value="<?php echo $fetch->bms_work_desc;?>">
						</td>
						<td> 
							<?php
							$result1 = mysqli_query($con,"SELECT x.work_vlu,x.comission_basic FROM prj_bms_work_valuation x,prj_bms_valuation y WHERE x.bms_work_id = '$fetch->id' AND y.project_id='$prj_id' AND y.subprj_id='$sub_prj_id' AND y.unique_id=x.unique_id");
							$count = mysqli_num_rows($result1);
							$fetch_work = mysqli_fetch_object($result1);
							
							?>
							<input type="text" name="total_unit<?php echo $fetch->bms_work;?>" id="total_unit<?php echo $i;?>" class="form-control tu<?php echo $fetch->bms_work;?>" readonly>

						</td>
						
						<td>
						<?php
					 if(isset($fetch_work->comission_basic)){ echo $fetch_work->comission_basic; }
						?>
						<input type="hidden" name="rate<?php echo $fetch->bms_work;?>" id="rate<?php echo $i;?>" value="<?php echo $fetch_work->comission_basic;?>">
						</td>
						<td>
							<select class="form-control si<?php echo $fetch->bms_work;?>" name="igst<?php echo $fetch->bms_work;?>" id="igst<?php echo $i;?>">
									<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.igst =z.id AND y.bms_id = '$fetch->id'");
												$fetch_updt = mysqli_fetch_object($sql_udpt);

													echo '<option value="'. $fetch_updt->igst . '">' . $fetch_updt->gstslab .'</option>';
												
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
			
			
		$('#cgst<?php echo $i;?>').change(function(){
			var a = $('#cgst<?php echo $i;?>').val();
      		$.ajax({
					url:'get_sgstvalue.php',
					data:{cgst:a},
					type:'POST',
					success:function(res){
						var ss = $.trim(res);
         
				var b = $('#sgst<?php echo $i;?>').val(ss);			
					}
				});
      	});
		
    $('#sgst<?php echo $i;?>').change(function(){

		var a = $('#cgst<?php echo $i;?>').val();
	  	var b = $('#sgst<?php echo $i;?>').val();
	  	 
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

$('#chcc<?php echo $i;?>').change(function(){

    	 
    	 		 $("#tsksbmt").click(function(){
    	 		 	$(".si<?php echo $fetch->bms_work;?>").prop('required',false);
    	 		 	if($('#chcc<?php echo $i;?>').is(":checked")){
    	 		 		$(".s<?php echo $fetch->bms_work;?>").prop('required',true);
    	 	 var tunt = $('.tu<?php echo $fetch->bms_work;?>').val();
    	 	if(tunt ==''){
    	
    $('.tu<?php echo $fetch->bms_work;?>').css("border","2px solid #ec1313");
        alert("Please Select Total Unit");
        $('.tu<?php echo $fetch->bms_work;?>').focus();
        return false;
}
    else {
  return true;

}
}
 else{
    	 	$(".s<?php echo $fetch->bms_work;?>").prop('required',false);
    	 	$('.tu<?php echo $fetch->bms_work;?>').css("border","2px solid #D3D3D3");
    	 	//$('.tu<?php echo $fetch->bms_work;?>').blur();
    	 	
    	 }
});
    });
}else if((a != b) && (state_frm == state_to)){
	//alert("hello");
	$('#igst<?php echo $i;?>').css("pointer-events","none");
	$('#igst<?php echo $i;?>').val('');

$('#chcc<?php echo $i;?>').change(function(){

    	 
    	 		 $("#tsksbmt").click(function(){
    	 		 	$(".si<?php echo $fetch->bms_work;?>").prop('required',false);
    	 		 	if($('#chcc<?php echo $i;?>').is(":checked")){
    	 		 		$(".s<?php echo $fetch->bms_work;?>").prop('required',true);
    	 	 var tunt = $('.tu<?php echo $fetch->bms_work;?>').val();
    	 	if(tunt ==''){
    	
    $('.tu<?php echo $fetch->bms_work;?>').css("border","2px solid #ec1313");
        alert("Please Select Total Unit");
        $('.tu<?php echo $fetch->bms_work;?>').focus();
        return false;
}
    else {
  return true;

}
}
 else{
    	 	$(".s<?php echo $fetch->bms_work;?>").prop('required',false);
    	 	$('.tu<?php echo $fetch->bms_work;?>').css("border","2px solid #D3D3D3");
    	 	//$('.tu<?php echo $fetch->bms_work;?>').blur();
    	 	
    	 }
});
    });

	

}else if((a != b) && (state_frm != state_to)){
	
//alert("ksfkhello");
	$('#cgst<?php echo $i;?>').css("pointer-events","none"); 
	$('#sgst<?php echo $i;?>').css("pointer-events","none"); 
	$('#cgst<?php echo $i;?>').val(''); 
	$('#sgst<?php echo $i;?>').val('');
	//$('#igst<?php echo $i;?>').val('');
	$('#chcc<?php echo $i;?>').change(function(){

    	 
    	 		
    	 	
    	 		 $("#tsksbmt").click(function(){
    	 		 	if($('#chcc<?php echo $i;?>').is(":checked")){
    	 		 		$(".si<?php echo $fetch->bms_work;?>").prop('required',true);
    	 	 var tunt = $('.tu<?php echo $fetch->bms_work;?>').val();
    	 	if(tunt ==''){
    	
    $('.tu<?php echo $fetch->bms_work;?>').css("border","2px solid #ec1313");
        alert("Please Select Total Unit");
        $('.tu<?php echo $fetch->bms_work;?>').focus();
        return false;
}
    else {
  return true;

}
}
 else{
    	 	$(".si<?php echo $fetch->bms_work;?>").prop('required',false);
    	 	$('.tu<?php echo $fetch->bms_work;?>').css("border","2px solid #D3D3D3");
    	 	//$('.tu<?php echo $fetch->bms_work;?>').blur();
    	 	
    	 }
});
    	
    })

	
}

	});
</script>


						<td>
							<select class="form-control s<?php echo $fetch->bms_work;?>" name="cgst<?php echo $fetch->bms_work;?>" id="cgst<?php echo $i;?>">
								<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.cgst =z.id AND y.bms_id = '$fetch->id'");
												$fetch_updt = mysqli_fetch_object($sql_udpt);

													echo '<option value="'. $fetch_updt->cgst . '">' . $fetch_updt->gstslab .'</option>';
												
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

					
						
							<select class="form-control s<?php echo $fetch->bms_work;?>" name="sgst<?php echo $fetch->bms_work;?>" id="sgst<?php echo $i;?>">
								<?php if(isset($edit_id)){
												
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM prj_billprint x,prj_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.sgst =z.id AND y.bms_id = '$fetch->id'");
												$fetch_updt = mysqli_fetch_object($sql_udpt);

													echo '<option value="'. $fetch_updt->sgst . '">' . $fetch_updt->gstslab .'</option>';
												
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
						<td><input type="text" name="gst_val<?php echo $fetch->bms_work;?>" id="gg<?php echo $i;?>" class="form-control"  readonly value="<?php if(isset($edit_id)){ $sql_udpt = mysqli_query($con,"SELECT x.*,y.* FROM prj_billprint x,prj_amt_details y WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.bms_id = '$fetch->id'");$fetch_updt = mysqli_fetch_object($sql_udpt);echo $fetch_updt->gst_val;}?>"></td>

						<td><input type="text" name="amount<?php echo $fetch->bms_work;?>" id="amount<?php echo $i;?>" class="form-control" readonly value="<?php if(isset($edit_id)){ $sql_udpt = mysqli_query($con,"SELECT x.*,y.* FROM prj_billprint x,prj_amt_details y WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.bms_id = '$fetch->id'");$fetch_updt = mysqli_fetch_object($sql_udpt);echo $fetch_updt->amount;}?>"></td>
						
						<td>
							<input type="button" name="add[]" id="add<?php echo $i;?>" class="btn btn-primary" value="DETAILS">
						
						</td>
						<script>
				
					$(document).ready(function(){
						$('#showdetail<?php echo $i;?>').hide();
						$('#add<?php echo $i;?>').click(function(){
							$('#showdetail<?php echo $i;?>').slideToggle('2000');
							

						});
					});
						</script>
						<tr>
							<td colspan="12">
							<table class="table table-striped" id="showdetail<?php echo $i;?>" border='5' style="border-color:#0088BF;">
								
									<thead>
										<tr>
											<th>SLNO</th>
											<th>DISTRICT</th>
											<th>BLOCK</th>
											<th>GP</th>
											<th>VILLAGE</th>
											<th>HABITAT</th>
											<th>BILL MILST</th>
											<th>TOTAL SITE</th>
											<th>BILL UNIT</th>
											<th>BILL PENDING</th>
											<th>WC DATE</th>
											<th>VALUE</th>
										</tr>
									</thead>
									<tbody>
				<?php
				

                    $result2 = mysqli_query($con,"SELECT x.*,d.distname,d.id AS distid,b.blockname,b.id AS blockid,g.gpname,g.id AS gpid,v.villagename,v.id AS vllgid,j.bms_work FROM prj_bill_conversion x,prj_district d,prj_block b,prj_gpanchayat g,prj_village v,prj_bms_work_mstr j WHERE x.bms_id = '$fetch->id' AND  x.project_id='$prj_id ' AND x.sp_id='$sub_prj_id' AND x.dist_id=d.id AND x.block_id=b.id AND x.gp_id=g.id AND x.vllg_id=v.id AND j.id=x.bms_id GROUP BY x.habitate_name");

                      $z=1;
                    while($fetch_bms = mysqli_fetch_object($result2)){
										?>
										<tr>
					  <td>
					  	<input type="checkbox" name="check[]" id="check<?php echo $i.$z; ?>" class="chk<?php echo $i; ?>" value="<?php echo $fetch->id.$z;?>">

					  	<?php echo $z;?>
                                   </td>

                            <td><?php echo $fetch_bms->distname;?>
                              <input type="hidden" name="distid<?php echo $fetch->id.$z;?>" value="<?php echo $fetch_bms->distid;?>">
                            </td>
                            <td><?php echo $fetch_bms->blockname;?>
                              <input type="hidden" name="blockid<?php echo $fetch->id.$z;?>" value="<?php echo $fetch_bms->blockid;?>">
                            </td>
                            <td><?php echo $fetch_bms->gpname;?>
                              <input type="hidden" name="gpid<?php echo $fetch->id.$z;?>" value="<?php echo $fetch_bms->gpid;?>">
                            </td>
                            <td><?php echo $fetch_bms->villagename;?>
                                <input type="hidden" name="vllgid<?php echo $fetch->id.$z;?>" value="<?php echo $fetch_bms->vllgid;?>">
                            </td>
                            <td><?php echo $fetch_bms->habitate_name;?>
                              <input type="hidden" name="habitname<?php echo $fetch->id.$z;?>" value="<?php echo $fetch_bms->habitate_name;?>">
                            </td>
                            <td><?php echo $fetch->bms_work;?>
                              <input type="hidden" name="bmsid<?php echo $fetch->id.$z;?>" value="<?php echo $fetch->id;?>">
                            </td>
                            <td><?php echo $fetch_bms->qty;?>
                              <input type="hidden" name="quantity<?php echo $fetch->id.$z;?>" value="<?php echo $fetch_bms->qty;?>" id="qnty<?php echo $fetch->id.$z;?>">
                            </td>
                            <td>
                            	<input type="text" name="bill_unit<?php echo $fetch->id.$z;?>" class="form-control bu<?php echo $fetch->id;?>" style="width:50px;" id="biu<?php echo $fetch->id.$z;?>">

                            	<?php
                            		$add_cnv = mysqli_query($con,"SELECT SUM(cc) as cnv_cmp FROM prj_add_conversion WHERE bms_id = '$fetch->id' AND project_id='$prj_id ' AND subproject_id ='$sub_prj_id' AND habitate = '$fetch_bms->habitate_name'");
                            		$ft_cnv = mysqli_fetch_object($add_cnv);
                            		$csvn = $ft_cnv->cnv_cmp; ?>

                            		<input type="hidden" name="cnv_unit<?php echo $fetch->id.$z;?>" class="form-control cu<?php echo $fetch->id;?>" style="width:50px;" id="ciu<?php echo $fetch->id.$z;?>" value="<?php echo $ft_cnv->cnv_cmp; ?>">
                            	
                            </td>
                            
                            <td>
                            <?php
                           $sql_fetch_bill_unit = mysqli_query($con,"SELECT SUM(x.bill_unit) AS sum_billunit,total_site FROM prj_billprint_request x,prj_billprint y WHERE x.bms_id='$fetch->id' AND x.habitate='$fetch_bms->habitate_name' AND x.unique_id=y.unique_id AND y.first_approve_status !='4' AND y.second_approve_status !='4'");
                           //echo"SELECT SUM(bill_unit) AS sum_billunit,total_site FROM prj_billprint_request WHERE bms_id='$fetch->id' AND habitate='$fetch_bms->habitate_name'";
                           //echo $csvn;
							$fetch_bill_unit = mysqli_fetch_object($sql_fetch_bill_unit);

							if(isset($fetch_bill_unit->sum_billunit)){

								$bill_unt = $fetch_bill_unit->sum_billunit;
								//echo $bill_unt;
							}else{
								$bill_unt = '0';
								//echo $bill_unt;
							}
							if(isset($csvn)){

								$csvn1 = $csvn;
							}else{
								$csvn1 = '0';

							}
							//if($bill_unt != ''){
								$pending_unit = $csvn1 - $bill_unt;
							echo $pending_unit;
							// }else{
						 //	$pending_unit = '';
							// }
							
                            ?>
                            <input type="hidden" name="pending_unit" id="pnding_unt<?php echo $fetch->id.$z;?>" value="<?php echo $pending_unit;?>">
                            <!--  <input type="text" name="unt_raised" id="unt_raised<?php //echo $fetch->id.$z;?>" value="<?php //echo $bill_unt;?>"> -->
                            </td>
                            <td>
                              <?php echo $fetch_bms->complete_date;?>
                              <input type="hidden" name="complete_date<?php echo $fetch->id.$z;?>" value="<?php echo $fetch_bms->complete_date;?>">
                            </td>
                            <td>
                              <?php
                              echo $fetch_bms->work_val;
                              ?>
                              <input type="hidden" name="work_val<?php echo $fetch->id.$z;?>" value="<?php echo $fetch_bms->work_val;?>">
                           
                            </td>
                        
										</tr>
<script>
	$(document).ready(function(){
		
    	$('#biu<?php echo $fetch->id.$z;?>').prop("readonly",true);
         $("#check<?php echo $i.$z;?>").change(function() {
         	//var unt_rse = $('#unt_raised<?php echo $fetch->id.$z;?>').val();
         	var pend = $('#pnding_unt<?php echo $fetch->id.$z;?>').val();
		if($(this).is(":checked")){
			//alert($(this).val());
			$('#biu<?php echo $fetch->id.$z;?>').prop("readonly",false);
			
		}else{
			$('#biu<?php echo $fetch->id.$z;?>').prop("readonly",true);
			var nqt = $('#biu<?php echo $fetch->id.$z;?>').val();

			var ttlv = $('#total_unit<?php echo $i;?>').val();

			var minv = ttlv-nqt;
			$('#total_unit<?php echo $i;?>').val(minv);
			$('#biu<?php echo $fetch->id.$z;?>').val('');

		}

 		 if(pend == '0'){
      		$('#biu<?php echo $fetch->id.$z;?>').prop("disabled",true);
      	}

       	});	

        $('#biu<?php echo $fetch->id.$z;?>').keyup(function(){
        	var unt = $('#biu<?php echo $fetch->id.$z;?>').val();
        	//alert(unt);
        	var pndg = $('#pnding_unt<?php echo $fetch->id.$z;?>').val();
        	pndg1 = parseInt(pndg);
        	unt1 = parseInt(unt);
        	var qnty = $('#ciu<?php echo $fetch->id.$z;?>').val();
        	qnty1 = parseInt(qnty);
        	if(unt1 > qnty1){
        		alert("Unit Cannot be Grater than quantity");
        		$('#biu<?php echo $fetch->id.$z;?>').val('');

        	}else if(unt1 > pndg1){
        		alert("Unit Cannot be Grater than Bill Pending");
        		$('#biu<?php echo $fetch->id.$z;?>').val('');
        	}
        }); 
		
	});
</script>

<script>
                            	$(document).ready(function(){
                            		//gguygugugu
                            		$('#biu<?php echo $fetch->id.$z;?>').keyup(function(){
                            			var total = 0;
                            			$(".bu<?php echo $fetch->id;?>").each(function(){
                            				//alert($(this).val());
                            				 if($(this).val()!="")
         									              	{

                            				var sum = $(this).val();
                            				total += parseInt(sum);
                            				//$('#total_unit<?php echo $i;?>').val(total);
                            				//alert('#total_unit<?php //echo $i;?>');
                            			  }
                   
                            			});
                            		$('#total_unit<?php echo $i;?>').val(total);
                            		 $('#igst<?php echo $i;?>').val('');
                                 $('#gg<?php echo $i;?>').val('');
                                 $('#amount<?php echo $i;?>').val(''); 
                                  $('#cgst<?php echo $i;?>').val('');
				                         $('#sgst<?php echo $i;?>').val('');

                            		});
                            	});
                            </script>
									<?php $z++;} ?>
									<!-- <tr>
										<td colspan="10">
											<input type="submit" name="allsubmit" value="SUBMIT" class="btn btn-warning" id="gggg" style="float: right;">	
										</td>
									</tr> -->
									</tbody>
									
								</table>

									</td>
						</tr>
						
					</tr>

						
				<?php } $i++;} ?>
				</tbody>
						
			</table>
				
<?php
} 
?>



