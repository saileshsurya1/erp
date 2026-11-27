<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if( isset($_REQUEST['client_val']) )
{
	$client_id = $_POST['client_val'];
	$orgn_val = $_POST['orgn_val'];
	$client_text = $_POST['client_text']; $i=0;
	$sql1="SELECT * FROM coll_cmc_billprint WHERE client_id = '".$client_id."' AND inv_no != '' AND approve_status='7' AND orgn='$orgn_val' AND bill_type='PI' AND coll_status='0'";
	$result = mysqli_query($con,$sql1);
	
	if ( $result->num_rows > 0 ) 
	{
		while (	$fetch_query = mysqli_fetch_object($result)	) 
		{
			$i++;

			$PIunique_id = $fetch_query->unique_id;
			$bill_id = $fetch_query->id;
			$prj_id = $fetch_query->project_id;
			$sub_prj_id = $fetch_query->sp_id;

			$project = mysqli_query($con, "SELECT * FROM `prj_project` WHERE id='".$prj_id."' ");
			$res_project = mysqli_fetch_object($project);

			$sub_project = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE id='".$sub_prj_id."' ");
			$res_subproject = mysqli_fetch_object($sub_project);
		 	
		  	$prj_name= ($res_project->pname != '') ? $res_project->pname : 'NA';
		  	$subprj_name= ($res_subproject->spname != '') ? $res_subproject->spname : 'NA';

			$sql_WSPI_amount = mysqli_query($con,"SELECT SUM( amount ) AS WSPI_amount FROM `coll_cmc_amt_details` WHERE unique_id = '".$PIunique_id."' ");
			$res_WSPI_amount = mysqli_fetch_object($sql_WSPI_amount);
			$WS_PIamnt = ($res_WSPI_amount->WSPI_amount !='') ? $res_WSPI_amount->WSPI_amount : 0;


			// $sql_trlPI_amount = mysqli_query($con,"SELECT SUM( amount ) AS trailPI_amount FROM `coll_cmc_list_details` WHERE unique_id = '".$PIunique_id."' ");
			// $res_trlPI_amount = mysqli_fetch_object($sql_trlPI_amount);	
			// $trl_PIamnt = ($res_trlPI_amount->trailPI_amount !='') ? $res_trlPI_amount->trailPI_amount : 0;

			$total_PIamont = $WS_PIamnt;

			$invoice_no = $fetch_query->inv_no;
		  	?>
		  	<tr id="client_det_<?=$bill_id?>">
		  		<td> <label class="checkbox-inline"><input type="checkbox" class="PI_check" id="PI_check_<?= $bill_id ?>" name="PI_check[bill_id_<?= $bill_id ?>]" value="<?= $bill_id ?>" /><?= $i; ?></label> </td>
		  		<td>
		  			<?= $prj_name; ?><input type="hidden" class="form-control" name="project" id="project" value="<?= $prj_id; ?>">
		  		</td>
		  		<td>
		  			<?= $subprj_name; ?>
		  			<input type="hidden" class="form-control" name="subproject" id="subproject" value="<?= $sub_prj_id; ?>">
		  		</td>
		  		<td><?= $invoice_no ?></td>
		  		<td><?= date('d-m-Y',strtotime($fetch_query->invoice_date)); ?></td>
		  		<td><input type="text" class="form-control" name="PI_amt[<?= $bill_id ?>]" id="PI_amt<?=$bill_id?>" value="<?= $total_PIamont; ?>" readonly></td>
		  		<td><input type="text" class="form-control" name="rcvd_amt[<?= $bill_id ?>]" id="rcvd_amt<?=$bill_id?>" value="0" onkeyup="calc_reverse_amt(<?=$bill_id?>);"></td>
		  		<td><input type="text" class="form-control" name="deduct_amt[<?= $bill_id ?>]" id="deduct_amt<?=$bill_id?>" value="0" onkeyup="calc_reverse_amt(<?=$bill_id?>);"></td>
		  		<td><input type="text" class="form-control" name="reverse_amt[<?= $bill_id ?>]" id="reverse_amt<?=$bill_id?>" value="0" readonly></td>
		  		<td>
		  			<button type="button" id="detail<?=$bill_id?>" class="btn btn-info" data-toggle="collapse" data-target="#demo<?=$bill_id?>" onClick="validation_demo('<?=$bill_id?>');"><i class="fa fa-info-circle" aria-hidden="true"></i></button>
		  		</td>
		  	</tr>
		  	<tr id="demo<?=$bill_id?>" class="collapse">
		  		<td colspan="12" >
		  			<div class="table-responsive" id="table_mapping<?=$bill_id?>">
		  				
	  					<table class="table table-condensed">
							<thead style="background: #7fffca70;">
							  <tr>
								<th>SL.NO</th>
								<th>DIST</th>
								<th>BLOCK</th>
								<th>GP</th>
								<th>VILL</th>
								<th>HABITAT</th>
								<th>UNIT</th>
								<th>TOTAL UNIT</th>
								<th>RATE</th>
								<th>TOTAL BASIC</th>
								<!-- <th>IGST</th> -->
								<th>GST VALUE</th>
								<th>Grand Total</th>
								<th colspan="2">Action</th>
							  </tr>
							</thead>
							<tbody>
								<?php 
								$fetch_unique_id = $fetch_query->unique_id;
								$y  =1;
							    
								$res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE   y.sp_name = '$sub_prj_id' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");
								$count = mysqli_num_rows($res);
								if($count > 0){
								$res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE   y.sp_name = '$sub_prj_id' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");

								}else{
								$res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM main_prj_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE  z.project_id = '$prj_id' AND z.subprj_id = '$sub_prj_id' AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");

								}

								
								$sql_tt = "SELECT d.distname as dist1,b.blockname as block1,g.gpname as gp1,v.villagename as vil1, y.* FROM coll_cmc_billprint x,coll_cmc_amt_details y,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id='$fetch_unique_id' AND y.unique_id='$fetch_unique_id' AND d.id=y.dist AND b.id=y.block AND g.id=y.gp AND v.id=y.village AND x.coll_status='0'";
								$tt_result = mysqli_query($con,$sql_tt);
								$total_basic=0;
								$total_gst=0;
								$total_amount=0;
								$amt_detls_num=mysqli_num_rows($tt_result);
								?>
								<input type="hidden" name="amt_detls_num" class="form-control" id="amt_detls_num" value="<?php echo $amt_detls_num;?>">
								<?php
            					while($fetch = mysqli_fetch_object($tt_result)){

            					$total_basic_val=$fetch->amount-$fetch->gst_val;
            					$total_basic=$total_basic+$total_basic_val;

            					$total_gst_val=$fetch->gst_val;
            					$total_gst=$total_gst+$total_gst_val;

            					$total_amt_val=$fetch->amount;
            					$total_amount=$total_amount+$total_amt_val;	
								?>
								
								<tr>
									<td><?php echo $y;?>
									<input type="hidden" name="cmc_amt_id<?php echo $bill_id;?>[]" value="<?= $fetch->id ?>"> 
									<input type="hidden" name="unique_id<?php echo $bill_id;?>[]" value="<?= $fetch->unique_id ?>"> 
									</td>
									<td><?php echo $fetch->dist1;?>
									</td>
									<td><?php echo $fetch->block1;?>
									</td>
									<td><?php echo $fetch->gp1;?>
									</td>
									<td><?php echo $fetch->vil1;?>
									</td>
									<td><?php $habitate=$fetch->habitate; echo $habitate?>
									<input type="hidden" name="habitate<?php echo $y.$bill_id;?>[]" class="form-control habit<?php echo $bill_id;?>" id="habitate<?php echo $y.$bill_id;?>" value="<?php echo $fetch->habitate;?>">
									</td>
									<td><?php $unt =  $fetch->unit;echo $unt;?>
									</td>
									<td>
										<input type="text" name="total_unit<?php echo $y.$bill_id;?>" id="total_unit<?php echo $y.$bill_id;?>" class="form-control tu<?php echo $y.$bill_id;?>" value="<?php echo $fetch->total_unit;?>">
									</td>
									<td>
									<?php
									$result1 = mysqli_query($con,"SELECT main_basic FROM prj_valuation WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id'");
									if(mysqli_num_rows($result1) > 0){
									$fetch_rate = mysqli_fetch_object($result1);
									$rate =  $fetch_rate->main_basic;
									}else{
									$result1 = mysqli_query($con,"SELECT basic_amount FROM main_valuation_add WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id'");
									$fetch_rate = mysqli_fetch_object($result1);
									$rate =  $fetch_rate->basic_amount;
									}

									?>
									<input type="text" name="rate<?php echo $y.$bill_id;?>" class="form-control" id="rate<?php echo $y.$bill_id;?>" value="<?php echo $rate;?>">
									</td>
									<td>
										<input type="text" name="basic_amount<?php echo $y.$bill_id;?>" class="form-control" id="basic_amount<?php echo $y.$bill_id;?>" value="<?php echo $total_basic_val;?>">
									</td>
									<!-- <td>
										<select class="form-control si<?php echo $fetch->habitatname;?>" name="igst<?php echo $fetch->habitatname;?>" id="igst<?php echo $i;?>">

											<option value="">SELECT IGST</option>
											<?php
											$sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";
											$res_igst = mysqli_query($con,$sql_igst);
											while ($fetch_igst = mysqli_fetch_object($res_igst)) {?>
											<option value="<?php echo $fetch_igst->id;?>" <?php if($fetch_igst->id==$fetch->igst){echo "selected";} ?>><?php echo $fetch_igst->gstslab;?></option>
											<?php
											}
											?>
										</select>
									</td> -->
									<td>
									<input type="text" name="gst_val<?php echo $y.$bill_id;?>" id="gg<?php echo $y.$bill_id;?>" class="form-control"  readonly value="<?php if(isset($fetch->gst_val)){ echo $fetch->gst_val;}?>" >

									<input type="hidden" name="igst_id<?php echo $y.$bill_id;?>" id="igst_id<?php echo $y.$bill_id;?>" class="form-control"  readonly value="<?php if(isset($fetch->igst)){ echo $fetch->igst;}?>" >
									</td>
									<td><input type="text" name="amount<?php echo $y.$bill_id;?>" id="amount<?php echo $y.$bill_id;?>" class="form-control amnt<?php echo $y;?>" readonly value="<?php if(isset($fetch->amount)){ echo $fetch->amount;}?>">
									</td>
									<td>
									<a class="btn btn-primary btn-outline btn-xs add<?php echo $y.$bill_id;?>"><i class="fa fa-edit" aria-hidden="true" ></i>
									</a>
									</td>
									<td>
									<button class="btn btn-danger btn-outline btn-xs" onclick="Reset_Form('<?php echo $y;?>',<?php echo $y.$bill_id;?>)"><i class="fa fa-trash" aria-hidden="true"></i></button>
									</td>
								</tr>
								<script type="text/javascript">
									$(document).ready(function(){
									$('#showdetail<?php echo $y.$bill_id;?>').hide();
									$('.add<?php echo $y.$bill_id;?>').click(function(){
										$('#showdetail<?php echo $y.$bill_id;?>').slideToggle('2000');
										

									});
								});
								</script>
								<tr>
									<td colspan="14">
									  <div class="table-responsive" >
									    <div id="showdetail<?php echo $y.$bill_id;?>">
									      <table class="table table-striped sstbl" border="4">

									        <thead >
									        <tr>
									        <th>SLNO</th>
									        <th>PERIOD</th>
									        <th>UNIT</th>
									        <th>PASS</th>
									        <th>BILLED</th>
									        <th>YET TO PASS</th>
									        <th>UNBILLED</th>
									        <th>RAISE</th>

									        </tr>
									        </thead>
									        <tbody>

									        <?php  

									        $total_unit=0;
									        $k = 1;
									        $list_sql="SELECT z.*,x.sp_id,x.project_id FROM coll_cmc_billprint x,coll_cmc_list_details z WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=z.unique_id AND z.habitate LIKE '%$habitate%' AND x.unique_id='$fetch_unique_id'";
									        $sql_list = mysqli_query($con,$list_sql);
									        while($fetch_list = mysqli_fetch_object($sql_list)){

									        ?>

									        <tr>
									          <td>
									          	<input type="hidden" name="cmc_dtl_id<?php echo $y.$bill_id;?>[]" value="<?= $fetch_list->id ?>"> 
									            <?php echo $k;?><input type="checkbox" name="check<?php echo $y.$bill_id;?>[]" id="check<?php echo $y.$k.$bill_id; ?>" class="chk<?php echo $y; ?>" value="<?php echo $y.$bill_id;?>" checked>
									          </td>
									          <td><?php echo $fetch_list->period;?>
									          <input type="hidden" name="period_dt<?php echo $y.$k.$bill_id;?>" id="period_dt" value="<?php echo $fetch_list->period;?>">
									          </td>
									          <td><?php echo $fetch_list->unit;?>
									          <input type="hidden" name="unit_pr<?php echo $y.$k.$bill_id;?>" id="unit_pr" value="<?php echo $fetch_list->unit;?>">
									          </td>
									          <td>
									          <?php
									          $sql_passed = mysqli_query($con,"SELECT SUM(conversion) AS sm_convert FROM main_bill_conversion WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$habitate' AND period_date='$fetch_list->period'");
									          $fetch_passed = mysqli_fetch_object($sql_passed);
									          if(isset($fetch_passed->sm_convert)){
									          $total_conversion = $fetch_passed->sm_convert;
									          echo  $total_conversion;
									          }else{
									          $total_conversion = '0';
									          echo $total_conversion;
									          }

									          ?>
									          <input type="hidden" name="passed<?php echo $y.$k.$bill_id;?>" id="pass<?php echo $y.$k.$bill_id;?>" value="<?php echo $total_conversion;?>">
									          </td>

									          <td>
									          <input type="hidden" name="habit<?php echo $bill_id;?>" value="<?php echo $fetch_list->habitate;?>">
									          <?php

									          if(isset($fetch_list->unique_id)){
									          $habitate_real=$fetch_list->habitate;
									          $sql_bill="SELECT  SUM(raised_unit) AS sm_raisd FROM coll_cmc_list_details  WHERE period='$fetch_list->period'  AND habitate='$habitate_real' AND unique_id='$fetch_list->unique_id'";
									          $sql_billed = mysqli_query($con,$sql_bill);
									          $fetch_billed = mysqli_fetch_object($sql_billed);
									          if(isset($fetch_billed->sm_raisd)){
									          $billed = $fetch_billed->sm_raisd;
									          //echo $billed;
									          }else{
										          $billed =0;
										          }
									          }
									          else{
									          $billed = 0;
									          //echo $billed;
									          }
									          $sql_final = "SELECT SUM(raised_unit) AS sm_raisd FROM coll_cmc_list_details WHERE period='$fetch_list->period' AND habitate='$habitate_real' AND unique_id!='$fetch_list->unique_id' AND app_status='0'";
									          $res_final = mysqli_query($con,$sql_final);
									          $fetch_final = mysqli_fetch_object($res_final);
									          $res_final_num=mysqli_num_rows($res_final);
									          if($res_final_num > 0){?>
									          <input type="hidden" name="billeddorg" value="<?php if(isset($fetch_final->sm_raisd)){echo $fetch_final->sm_raisd;}else{?>0<?php }?>" id="billeddorg<?php echo $y.$k.$bill_id;?>">


									          <input type="hidden" name="billedd" value="<?php if(isset($fetch_final->sm_raisd)){echo $fetch_final->sm_raisd;}?>" id="billed<?php echo $y.$k.$bill_id;?>">

									          <?php }else{?>
									          <input type="hidden" name="billeddorg" value="0" id="billeddorg<?php echo $y.$k.$bill_id;?>">
									          <input type="hidden" name="billedd" value="<?php if(isset($billed)){echo $billed;}?>" id="billed<?php echo $y.$k.$bill_id;?>">
									          <?php }

									          ?> 


									          <span id="t_billed<?php echo $y.$k.$bill_id;?>"></span>
									          </td>
									          <td>
									          <?php
									          $yet_to_pass = $fetch_list->unit - $total_conversion;
									          if(isset($yet_to_pass)){
									          echo $yet_to_pass; 
									          }else{
									          $yet_to_pas = 0;
									          echo $yet_to_pass;
									          }
									          ?>
									          <input type="hidden" name="yet_to_pass<?php echo $y.$k.$bill_id;?>" id="yet_to_pass<?php echo $y.$k.$bill_id;?>" value="<?php echo $yet_to_pass;?>">
									          </td>
									          <td>
									          <?php
									          if($billed != ''){
									          $pending = $total_conversion - $billed;
									          //echo $pending;
									          }else{
									          $pending = '0';
									          //echo $pending;
									          }

									          ?>
									          <input type="hidden" name="pending_unit" id="pnding_unt<?php echo $fetch_list->habitate.$k;?>" value="<?php echo $pending;?>">
									          <input type="hidden" name="originalpending_unit" id="originalpending_unit<?php echo $y.$k.$bill_id;?>" value="">

									          <span id="t_pending<?php echo$y.$k.$bill_id;?>"></span>
									          </td>
									          <td>
									          <!--  <?php
									          if( $fetch_list->first_approve_status == 1 AND $fetch_list->first_approve_status== 1){
									          echo "hello";
									          }
									          ?> -->
									          <input type="text" name="bill_unit<?php echo $y.$k.$bill_id;?>" class="form-control bu<?php echo $y.$k.$bill_id;?>" style="width:50px;" id="biu<?php echo $y.$k.$bill_id;?>" value="<?php if(isset($fetch_list->raised_unit)){echo $fetch_list->raised_unit;}?>">

									          </td>
									        </tr>
									        <script>
									        $(document).ready(function(){
										        if($('#PI_check_<?php echo $bill_id?>').is(":checked")){
										        $('#detail<?php echo $bill_id?>').prop('disabled', false);
										        }else{
										        $('#detail<?php echo $bill_id?>').prop('disabled', true);
										        }
									    	});

									    	$('#PI_check_<?php echo $bill_id?>').click(function(){

									    		if($('#PI_check_<?php echo $bill_id?>').is(":checked")){
										        $('#detail<?php echo $bill_id?>').prop('disabled', false);
										        }else{
										        $('#detail<?php echo $bill_id?>').prop('disabled', true);
										        }

									    	});


									        $(document).ready(function(){
									        var bll = $('#billeddorg<?php echo $y.$k.$bill_id;?>').val();
									        var bilunt = $('#biu<?php echo $y.$k.$bill_id;?>').val();


									        var tbl = Number(bll) + Number(bilunt) ;
									        $('#t_billed<?php echo $y.$k.$bill_id;?>').text(tbl);
									        $('#billed<?php echo $y.$k.$bill_id;?>').val(tbl);
									        var passed = $('#pass<?php echo $y.$k.$bill_id;?>').val();
									        var bld = $('#t_billed<?php echo $y.$k.$bill_id;?>').text();

									        var total_pending = Number(passed) - Number(bld);
									        //alert(total_pending);

									        $('#t_pending<?php echo $y.$k.$bill_id;?>').text(total_pending);
									        $('#pnding_unt<?php echo $y.$k.$bill_id;?>').val(total_pending);

									        //previous pending 
									        var prv_billed = $('#billeddorg<?php echo $y.$k.$bill_id;?>').val();

									        prv_pending =  Number(passed) - Number(prv_billed);
									        $('#originalpending_unit<?php echo $y.$k.$bill_id;?>').val(prv_pending);

									        });



											$('#biu<?php echo $y.$k.$bill_id;?>').keyup(function(){
											var unt = $('#biu<?php echo $y.$k.$bill_id;?>').val();

											//alert(unt);
											var orgbilled = $('#billed<?php echo $y.$k.$bill_id;?>').val();
											var orgpending = $('#pnding_unt<?php echo $y.$k.$bill_id;?>').val();
											//alert(unt);
											var pndg = $('#pnding_unt<?php echo $y.$k.$bill_id;?>').val();
											pndg1 = Number(pndg);
											//alert(pndg1);
											unt1 = Number(unt);
											var passed = $('#pass<?php echo $y.$k.$bill_id;?>').val();
											pass1 = Number(passed);
											var prv_pending = $('#originalpending_unit<?php echo $y.$k.$bill_id;?>').val();
											if(unt1 > pass1){

											$('#t_billed<?php echo $y.$k.$bill_id;?>').text(0);
											$('#t_pending<?php echo $y.$k.$bill_id;?>').text(orgpending);
											alert("Unit Cannot be Grater than quantity");
											$('#biu<?php echo $y.$k.$bill_id;?>').val('');
											$('#billed<?php echo $y.$k.$bill_id;?>').val(0);
											var b =$('#billed<?php echo $y.$k.$bill_id;?>').val();
											var total_pending = Number(passed) - Number(b) ;
											$('#t_pending<?php echo $y.$k.$bill_id;?>').text(total_pending);

											}
											else if(unt1 > prv_pending){
											$('#biu<?php echo $y.$k.$bill_id;?>').val('');
											alert("Unit Cannot be Grater than Bill Pending");
											}
											else{





											var blll = $('#billeddorg<?php echo $y.$k.$bill_id;?>').val();
											//alert(blll);
											var total_billed = Number(blll) + Number(unt) ;
											//alert(total_billed);
											$('#t_billed<?php echo $y.$k.$bill_id;?>').text(total_billed);
											$('#billed<?php echo $y.$k.$bill_id;?>').val(total_billed);
											var ttl = $('#billed<?php echo $y.$k.$bill_id;?>').val();
											var passed = $('#pass<?php echo $y.$k.$bill_id;?>').val();
											var total_pending = Number(passed) - Number(ttl) ;
											//alert(total_pending);
											$('#t_pending<?php echo $y.$k.$bill_id;?>').text(total_pending);
											$('#pnding_unt<?php echo $y.$k.$bill_id;?>').text(total_pending);


											}



											}); 

									        </script>
									        <script>
								              $(document).ready(function(){
								                $('#biu<?php echo $y.$k.$bill_id;?>').keyup(function(){
								                  //alert(<?php echo $fetch->habitate;?>).val());
								                 var total = 0;
								                  $('.bu<?php echo $y.$k.$bill_id;?>').each(function(){
								                    if($(this).val() !=''){
								                      var sum =  $(this).val();
								                      //alert(sum);
								                      total +=parseInt(sum);

								                    }
								                  });
								                  $('#total_unit<?php echo $y.$bill_id;?>').val(total);
								                  calculate_amount('<?php echo $y;?>',total,<?php echo $y;?>,<?php echo $bill_id;?>);
								                  //Get_grand_total('<?php echo $bill_id;?>');
								                });
								              });
								            </script>


									        <?php $k++;}
									        ?>


									        </tbody>
									      </table>
									    </div>
									  </div>
									</td>
								</tr>
<script type="text/javascript">
function Reset_Form(habitate,y){

	$('.bu'+habitate).each(function(){
	$('.bu'+habitate).val('');
	});
	$('.chk'+habitate).each(function(){
	$('.chk'+habitate).prop('checked', false); 
	});

	var total = 0;
	var c=1;
	$('.bu'+habitate).each(function(){
	if($(this).val() !=''){
	var sum =  $(this).val();
	//alert(sum);
	total +=parseInt(sum);

	}
	var bll = $('#billeddorg'+habitate+c).val();
	var bilunt = $('#biu'+habitate+c).val();

	var tbl = Number(bll) + Number(bilunt) ;
	$('#t_billed'+habitate+c).text(tbl);
	$('#billed'+habitate+c).val(tbl);
	var passed = $('#pass'+habitate+c).val();
	var bld = $('#t_billed'+habitate+c).text();

	var total_pending = Number(passed) - Number(bld);
	//alert(b);

	$('#t_pending'+habitate+c).text(total_pending);
	$('#pnding_unt'+habitate+c).val(total_pending);

	//previous pending 
	var prv_billed = $('#billeddorg'+habitate+c).val();

	prv_pending =  Number(passed) - Number(prv_billed);
	$('#originalpending_unit'+habitate+c).val(prv_pending);
	c++;
	});
	$('#total_unit'+habitate+y).val(total);
	calculate_amount(habitate,total,y);
	//alert('billeddorg<?php echo $fetch->habitate.$k?>')

	

}
</script>

<script type="text/javascript">

function Get_grand_total(bill_id){
	var c=1;
	let checked_CMC = [];
	$('.habit'+bill_id).each(function(){

			var CMC_name=$(this).val();
			// var t_unit=$('input[name="gst_val'+CMC_name+c+bill_id+'"]').val();
			// alert(t_unit);
			checked_CMC.push({
			    'total_unit': $('input[name="total_unit'+c+bill_id+'"]').val(),
			    'rate': $('input[name="rate'+c+bill_id+'"]').val(),
			    'gst_val': $('input[name="gst_val'+c+bill_id+'"]').val(),
			    'basic_amount': $('input[name="basic_amount'+c+bill_id+'"]').val(),
			    'amount': $('input[name="amount'+c+bill_id+'"]').val(),
			});
			c++;
			//console.log(checked_CMC);
	});
	var temp_data = { "checked_CMC":checked_CMC  };

	$.ajax({
          url:'ajax_Collection/get_grand_total.php',
          data:temp_data,
          type:'POST',
          success:function(cat){
          //alert(cat);
            var ss = $.trim(cat);
            var de = ss;
            spl = de.split("*");
            $('#g_total_basic'+bill_id).val(spl[0]);
			$('#g_total_gst'+bill_id).val(spl[1]);
			$('#g_total_amnt'+bill_id).val(spl[2]);
          }
        });
	
} 
</script>
<script type="text/javascript">


function calculate_amount(habitate,total,y,bill_id)
{
 
  //alert(total+' '+habitate+' '+y);
  
  //alert('rate'+habitate)
  var rate = $('#rate'+y+bill_id).val();
  //alert(rate);
  var total_basic= Number(rate)*Number(total);

  $('#basic_amount'+y+bill_id).val(total_basic);

  var igst = $('#igst_id'+y+bill_id).val();
      //alert(igst);
      if( igst != ''){
        total_unit = total;
        rate = $('#basic_amount'+y+bill_id).val();
        //alert(rate);
        $.ajax({
          url:'cmc_get_gstvalue.php',
          data:{igst_val:igst,tunit:total_unit,rate_vlu:rate},
          type:'POST',
          success:function(cat){
          	//alert(cat);
            var ss = $.trim(cat);
            var de = ss;
            spl = de.split("*");
            $('#gg'+y+bill_id).val(spl[0]);
            $('#amount'+y+bill_id).val(spl[1]);
            Get_grand_total(bill_id);
          }

        });

      }else{
          
          $('#gg'+y+bill_id).val('');
            $('#amount'+y+bill_id).val(''); 
      }

    
}
</script>
<script type="text/javascript">
	$('#EI_submit').on('click',function(){

			let err = 0;
			var checked = $(".PI_check:checked").length > 0;
	    	if (!checked) 
			{
				err += 1;
				alert("Please check at least one checkbox");
			}

			$('.PI_check:checked').each(function() {
				let check_id = this.value;
				let rcvd_amt = $('#rcvd_amt'+check_id).val(),
					deduct_amt = $('#deduct_amt'+check_id).val(),
					g_total_amnt = $('#g_total_amnt'+check_id).val();
;
				let total_amt = parseFloat(rcvd_amt) + parseFloat(deduct_amt);

				if ( total_amt!=g_total_amnt ) 
				{
					err += 1;
					alert("Please ensure that RECEIVED + DEDUCTION = GRAND TOTAL");
					$('#rcvd_amt'+check_id).css("border","1px solid red");
					$('#deduct_amt'+check_id).css("border","1px solid red");
					$('#g_total_amnt_'+check_id).css("border","1px solid red");
				}
				else
				{
					$('#rcvd_amt'+check_id).css("border","1px solid green");
					$('#deduct_amt'+check_id).css("border","1px solid green");
					$('#g_total_amnt'+check_id).css("border","1px solid green");
				}

			});

		  	if(err > 0)
		  	{
		    	return false; 
		  	}

		});
</script>
								<?php $y++;}?>
								<?php

									//  	$TRLtot_tax_amnt += $total_basic_trail; 
					    //                 $TRLtotal_gst_val += $total_GST_trial;
					    //                 $TRLgrand_total += $grand_total_trial; 
									// }

					    //             $tot_tax_amnt = $WStot_tax_amnt + $TRLtot_tax_amnt;
					    //             $total_gst_val = $WStotal_gst_val + $TRLtotal_gst_val;
					    //             $grand_total = $WSgrand_total + $TRLgrand_total;
									?>
									<tr>
										<th colspan="9" style="text-align:right">TOTAL</th>
										<th class="total_basic">
											<input type="text" id="g_total_basic<?php echo $bill_id;?>" class="form-control" name="g_total_basic" value="<?php echo $total_basic;?>"  readonly>	
										</th>
										<th class="total_gst">
											<input type="text" id="g_total_gst<?php echo $bill_id;?>" class="form-control" name="g_total_gst" value="<?php echo $total_gst;?>" readonly>		
										</th>
										<th colspan="3" class="grand_total">
											<input type="text" id="g_total_amnt<?php echo $bill_id;?>" class="form-control" name="g_total_amnt" value="<?php echo $total_amount;?>" readonly>	
										</th>
									</tr>
							</tbody>
						</table>
					</div>
				</td>
			</tr>
		  	
		  	<?php
		}
	}
	else
	{
		?>
			<tr>
				<td colspan="10" style="color:red;text-align:center;"><b>NO DATA FOUND</b></td>
			</tr>
		<?php
	}
}

?>

<script type="text/javascript">

	function calc_reverse_amt(bill_id)
	{
		let PI_amt = $('#PI_amt'+bill_id).val();
		let rcvd_amt = $('#rcvd_amt'+bill_id).val();
		let deduct_amt = $('#deduct_amt'+bill_id).val();

		let reversed_amt = parseFloat(PI_amt) - ( parseFloat(rcvd_amt) + parseFloat(deduct_amt) );
		// alert(reversed_amt);
		$('#reverse_amt'+bill_id).val(reversed_amt.toFixed(2));
	}

	function validation_demo(bill_id)
	{
		let error = 0;
		let rcvd_amt = $('#rcvd_amt'+bill_id).val();
		
		if ( !$('#PI_check_'+bill_id).is(":checked") ) 
		{
			error += 1;
			alert('The relevant checkbox is not checked');
		}
		else
		{
			$('#PI_check_'+bill_id).css("border","1px solid green");
		}

		if ( rcvd_amt == 0 || rcvd_amt =='' ) 
		{
			error += 1;
			$('#rcvd_amt'+bill_id).css("border","1px solid red");
		}
		else
		{
			$('#rcvd_amt'+bill_id).css("border","1px solid green");
		}

	  	if(error > 0)
	  	{
	    	return false; 
	  	}
	  	else
	  	{
	  		return true;
	  	}
	}

	/*FOR REMOVE RECORD FROM TEMP & AFTER SUBMIT
	********************************************/
	function remove_PI_record(uniq_id, row_id, bill_agnst, bmsid, type, e)
	{
		// alert(uniq_id);
		e.preventDefault();

		let project_id = $('#proj').val();
		let subproject_id = $('#spid').val();

		$.ajax({
			url:'ajax_Collection/remove_record.php',
			data: { uniq_id:uniq_id, temp_row_id:row_id, bill_agnst:bill_agnst, bmsid:bmsid, type:type },
			type:'POST',
			dataType: 'json',
			beforeSend:function(){
				// alert(this.data);return false;
			},
			success:function(res){

				if ( type=='real_rec' ) 
				{
					if ( res==uniq_id ) 
					{
						location.reload();
					}

					if ( res==2 ) 
					{
						$('#add_updt_btn_row').append('<span class="alert alert-danger" style="margin-left:10px;" ><b>Unable to Deleted.</b></span>');
					}
				}

				setTimeout(function(){
				  	if ( $('#add_updt_btn_row span').length > 0 ) 
				  	{
				    	$('#add_updt_btn_row span').remove();
				  	}
				}, 4000);

			}
		});
	}


	/*function mapping_record_PI(bill_id, unique_id, prj_id, sp_id)
	{
    	$.ajax({
    		url:'ajax_Collection/mapping_record_PI.php',
    		data:{ bill_id:bill_id, unique_id:unique_id, prj_id:prj_id, subprj_id:sp_id },
    		beforeSend:function(){
    			// alert(this.data); return false;
    		},
    		type:'POST',
    		dataType: 'html',
    		success:function(response){

    			$('#table_mapping'+bill_id).html(response);

        	}
     	});
	}*/
</script>

<script type="text/javascript">
	$(document).ready(function(){

	  	$(".bill_unit").keypress(function(event) {
	      	return isNumberKey(event);
	  	});

	});
</script>