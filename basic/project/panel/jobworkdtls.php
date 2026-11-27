<?php 
require_once('../../config.php');
require_once('function.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: getworkdtls.php <self page name>
# About Page: This page is used to fetch all the BMS details after select job orderfrom job_order_rqst page.
        
# Creation By: jyotirani Panda 
# Creation Date: 2022-02-11

# Linked Page(s): job_order_rqst.php

-->

<?php

if(isset($_SESSION['UNIQUE']))
{
	$unqi = $_SESSION['UNIQUE'];
	$neval = '1';
}
if(isset($_GET['unqis']))
{
	$unqi = $_GET['unqis'];
	$neval = '2';
}

$vendor_id = $_GET['vendor_id'];
$jobordno = $_GET['jobordno'];

$getproj =  mysqli_query($con,"SELECT * FROM `prj_joborder_req` WHERE `jon`='$jobordno'");

$get_proj = mysqli_fetch_object($getproj);

 $proj = $get_proj->proj_id;

 $uniqval = $get_proj->uniqval;

$sql = mysqli_query($con,"select * from `prj_joborder_req_dtls` where uniqcode = '$uniqval' AND status='1'") or die(mysqli_error($con));

 //qty uom unit_price total_amnt gst_percnt gst_val tot_val

 ?>

<div class="table-responsive">
	<table class="table table-bordered">
 		<thead>
 			<tr>
 				<th><input type="checkbox" class="form-check-input" id="choose_all" name="choose_all_mat1"></th>
 				<th>BMS</th>
 				<th>Work Desc</th>
 				<th>SAC Code</th>
 				<th>Qty</th>
 				<th>UOM</th>
 				<th>Unit Price</th>
 				<th>Total Amt</th>
 				<th>GST%</th>
 				<th>GST Val</th>
 				<th>Total Val</th>
 			</tr>
 		</thead>
 		<tbody>
 			<?php							
				$cnt =0;
				while($row = mysqli_fetch_object($sql)){
				 $bm = $row->bm;
				$wdescp = $row->work_descp;
				$sac = $row->ssc_code;
				$uom = $row->uom;
				$blnc = $row->jo_qty;
				$bms = getDtls($con,'sub_bms','prj_sub_bms','id',$bm);
				$subproj = $row->sub_proj_id;
				
			?>
		<tr>
	  <input type="hidden" name="jobordno" id="jobordno" value="<?php echo $jobordno;?>">
	  <input type="hidden" name="vendor_id" id="vendor_id" value="<?php echo $vendor_id;?>">
				<td>
					<input type="checkbox" id="chk<?php echo $cnt; ?>" name="chk[]" value="<?php echo $cnt; ?>" class="chk3">
				</td>

				<td>
					<input type="text" name="bm<?php echo $cnt; ?>" id="bm<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo $bms; ?>">
 					<input type="hidden" name="bm_id<?php echo $cnt; ?>" id="bm_id<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo $bm; ?>">
				</td>

				<td>
					<input type="text" name="wdescp<?php echo $cnt; ?>" id="wdescp<?php echo $cnt; ?>" readonly class="form-control" value="<?php echo $wdescp; ?>">
				</td>

				<td>
					<input type="text" id="ssc_code<?php echo $cnt; ?>" name="ssc_code<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo $sac; ?>">
				</td>
				
				<td>
					
					<input type="text" name="qty<?php echo $cnt; ?>" id="qty<?php echo $cnt; ?>" class="form-control asqty<?php echo $cnt; ?> asqty1 chk31" readonly="">
					
					<input type="hidden" name="blnc_qty<?php echo $cnt; ?>" id="blnc_qty<?php echo $cnt; ?>" class="form-control" value="<?php echo $blnc; ?>">
				</td>

				<td>
					<input type="text" name="uom<?php echo $cnt; ?>" id="uom<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo $uom; ?>">
				</td>

				<td>
					<input type="text" name="unit_price<?php echo $cnt; ?>" id="unit_price<?php echo $cnt; ?>" class="form-control chk31" readonly="">
				</td>

				<td>
					<input type="text" name="total_amnt<?php echo $cnt; ?>" id="total_amnt<?php echo $cnt; ?>" class="form-control" readonly>
				</td>

				<td>
					<select name="gst_percnt<?php echo $cnt; ?>" id="gst_percnt<?php echo $cnt; ?>" class="form-control chk31" readonly="">
						<option value="">Select GST%</option>
						<option value="0">0%</option>
						<option value="5">5%</option>
						<option value="12">12%</option>
						<option value="18">18%</option>
						<option value="28">28%</option>
					</select>
					<input type="hidden" name="unq" id="unq" value="<?php echo $unqi; ?>">
					<input type="hidden" name="neval" id="neval" value="<?php echo $neval; ?>">
				</td>

				<td>
					<input type="text" name="gst_val<?php echo $cnt; ?>" id="gst_val<?php echo $cnt; ?>" class="form-control" readonly>
				</td>

				<td>
					<input type="text" name="tot_val<?php echo $cnt; ?>" id="tot_val<?php echo $cnt; ?>" class="form-control" readonly>
					<input type="hidden" name="proj" id="proj" value="<?php echo $proj; ?>">
 					<input type="hidden" name="subproj" id="subproj" value="<?php echo $subproj; ?>">
				</td>

				 <td>
						<input type="button" name="add[]" id="add<?php echo $cnt;?>" class="btn btn-primary" value="DETAILS">
						
						</td>

					<script>
					$(document).ready(function(){
						$('#showdetail<?php echo $cnt;?>').hide();
						$('#add<?php echo $cnt;?>').click(function(){
						$('#showdetail<?php echo $cnt;?>').slideToggle('2000');
							

						});
					});
						</script>
       
			</tr>

			<!-- <script>
				$("#save").click(function(){
					if ($("#chk<?php echo $cnt; ?>").is(":checked")) {

						var qt = $('#qty<?php echo $cnt; ?>').val();
						var untp = $('#unit_price<?php echo $cnt; ?>').val();
						var gstp = $('#gst_percnt<?php echo $cnt; ?>').val();

						if(qt == ''){
							alert("Qty Required");
							$('#qty<?php echo $cnt; ?>').focus();
							return false;
						}

						if(untp == ''){
							alert("Unit Price Required");
							$('#unit_price<?php echo $cnt; ?>').focus();
							return false;
						}

						if(gstp == ''){
							alert("GST Percent Required");
							$('#gst_percnt<?php echo $cnt; ?>').focus();
							return false;
						}
		        

		      } 

	        
				});
			</script> -->

			<script>
				$('#chk<?php echo $cnt; ?>').click(function(){

			        if ($("#chk<?php echo $cnt; ?>").is(":checked")) {

			       // $('#qty<?php echo $cnt; ?>').removeAttr('readonly');
			        $('#unit_price<?php echo $cnt; ?>').removeAttr('readonly');
			        $('#gst_percnt<?php echo $cnt; ?>').removeAttr('readonly');

			        // $('#qty<?php echo $cnt; ?>').attr('required',true);
		        	// $('#unit_price<?php echo $cnt; ?>').attr('required',true);
		        	// $('#gst_percnt<?php echo $cnt; ?>').attr('required',true);

			        } 

			        else{
			          $('#qty<?php echo $cnt; ?>').attr('readonly', 'readonly');
			          $('#unit_price<?php echo $cnt; ?>').attr('readonly', 'readonly');
			          $('#gst_percnt<?php echo $cnt; ?>').attr('readonly', 'readonly');

			          // $('#qty<?php echo $cnt; ?>').removeAttr('required');
	          		// $('#unit_price<?php echo $cnt; ?>').removeAttr('required');
	          		// $('#gst_percnt<?php echo $cnt; ?>').removeAttr('required');

			        }
			      });
			</script>
			<script>
		      	
			  	
			  			  
			</script>


			<script>
			
			</script>

        <tr>
							<td colspan="12">
							<table class="table table-striped" id="showdetail<?php echo $cnt;?>" border='5' style="border-color:#0088BF;">
								
									<thead>
										<tr>
											<th>SLNO</th>
											<th>DIS</th>
											<th>BLOCK</th>
											<th>GP</th>
											<th>VILLAGE</th>
											<th>HABITAT</th>		
											<th>UNIT</th>
											<th>COMP%</th>
											<th>PEND%</th>
											<th>AMOUNT</th>
										
										</tr>
									</thead>
									<tbody>
							<?php
								 $result2 = mysqli_query($con,"SELECT x.*,y.*,z.*, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename` FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y,prj_vndr_all_assign z,prj_district a, prj_block b, prj_gpanchayat c, prj_village d  WHERE x.`unique_id` = y.`unique_id` AND y.`bms` =$bm AND x.vendor_jo='$jobordno' AND x.`unique_id` = z.`unique_id` AND z.`did`=a.`id` AND z.`bid`=b.`id` AND z.`gid`=c.`id` AND z.`vid`=d.`id` AND y.habitat=z.habitat and  y.status='0'");
                  $z=1;

               while($fetch = mysqli_fetch_object($result2)){


               	 $sumqry = mysqli_query($con,"SELECT unit_price,total FROM `prj_joborder_req_dtls` WHERE bm = '$bm' AND `uniqcode` = '$uniqval'");
                $sumfth = mysqli_fetch_object($sumqry);
                if(isset($sumfth->unit_price)){
                    $sum = $sumfth->total; 
                }else{
                    $sum = '0';
                }     
                    //echo $sum;
           
               // $workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work_value  FROM `prj_dpr_subwork` WHERE project_name = '$proj' AND sub_prj_id ='$row->sub_proj_id' AND sub_work = '$bm' AND vendor_name = '$get_proj->vendor' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and jo_no='$jobordno'");

                $workqry = mysqli_query($con," SELECT SUM(x.work_value) as work_value FROM prj_dpr_subwork x JOIN ( SELECT unique_id, MAX(approve) AS approve FROM prj_dpr_work GROUP BY unique_id ) y ON x.unique_id = y.unique_id WHERE x.project_name = '$proj' AND x.sub_prj_id = '$row->sub_proj_id' AND x.did='$fetch->did' AND x.bid='$fetch->bid'AND x.gid='$fetch->gid'AND x.vid='$fetch->vid'AND x.habitat='$fetch->habitat'AND x.sub_work='$bm'AND x.vendor_name='$get_proj->vendor' AND x.jo_no='$jobordno' AND y.approve != '2'");


               

                $workfth = mysqli_fetch_object($workqry);
                if(isset($workfth->work_value)){
                      $value = $workfth->work_value;
                }else{
                      $value = '0';
                }
                     // echo $value;
                 $pend = ($sum - $value);

                 if($sum==0){
                   $prc = 0;
                 }else{
                 $workper =(($sum - $pend)/$sum)*100;
                $prc = round($workper,2);
                $pendper =($pend/$sum)*100;
                  round($pendper,2);
                }
           $gets_data = mysqli_query($con,"SELECT x.*,y.*,z.* FROM `prj_temp_vendor_assign` x,`prj_temp_vndr_bms_assign` y,prj_temp_vndr_bms_assign z WHERE x.`unique_id` = y.`unique_id` AND y.`bms` =$bm AND x.vendor_old_jo='$jobordno' AND x.`unique_id` = z.`unique_id`  AND y.habitat=z.habitat AND y.habitat='$fetch->habitat'");

            $getvaluedata = mysqli_fetch_object($gets_data);

       
            if(isset($getvaluedata->habitat)){
                
             $habitatvalue =  str_replace(' ', '', $getvaluedata->habitat);
                }else{
                      $habitatvalue = '';
                }
          $getold_habitat = str_replace(' ', '', $fetch->habitat);
         
         					?>
		<tr id="cal<?php echo $cnt.$z;?>">
					  <td>
					  	<?php 
					  	if(($pendper>0) && ($habitatvalue)!=($getold_habitat)){
					  //if(($pendper>0)){
					  ?>
					  <input type="checkbox" name="check<?php echo $cnt; ?>[]" id="check<?php echo $cnt.$z; ?>"  class="chk<?php echo $cnt;?>"  value="<?php echo $row->bm.$z;?>">
					  		<?php } 

					  	  	else{ ?>
					  			<input type="checkbox" name="check[]" id="check<?php echo $cnt.$z; ?>"  class="chk<?php echo $cnt;?>"  value="<?php echo $row->bm.$z;?>" disabled>
					  		<?php } ?>
					  	<?php echo $z;?>
            </td>
         
            <td><?php echo $fetch->distname;?></td>
            <td><?php echo $fetch->blockname;?></td>
            <td><?php echo $fetch->gpname;?></td>
            <td><?php echo $fetch->villagename;?></td>
            <td><?php echo $fetch->habitat;?></td>
            <td><?php echo $fetch->qty;?>

              <input type="hidden" name="dist<?php echo $row->bm.$z;?>" class="form-control dist<?php echo $row->bm;?>" id="dist<?php echo $row->bm.$z;?>" value="<?=$fetch->did;?>">

              <input type="hidden" name="block<?php echo $row->bm.$z;?>" class="form-control block<?php echo $row->bm;?>" id="block<?php echo $row->bm.$z;?>" value="<?=$fetch->bid;?>">

              <input type="hidden" name="gp<?php echo $row->bm.$z;?>" class="form-control gp<?php echo $row->bm;?>" id="gp<?php echo $row->bm.$z;?>" value="<?=$fetch->gid;?>">

              <input type="hidden" name="village<?php echo $row->bm.$z;?>" class="form-control village<?php echo $row->bm;?>" id="village<?php echo $row->bm.$z;?>" value="<?=$fetch->vid;?>">

              <input type="hidden" name="habitat<?php echo $row->bm.$z;?>" class="form-control habitat<?php echo $row->bm;?>" id="habitat<?php echo $row->bm.$z;?>" value="<?=$fetch->habitat;?>">

             <input type="hidden" name="qtys<?php echo $row->bm.$z;?>" class="form-control qt<?php echo $row->bm;?>" id="qtys<?php echo $row->bm.$z;?>" value="<?=$fetch->qty;?>">

           </td>
     						
              <td>
		           <?php 
		             echo $prc; 
		            ?>
               <input type="hidden" name="comp<?php echo $row->bm.$z;?>" id="comp<?php echo $row->bm.$z;?>" value="<?=$prc?>">
              </td>

             <td>
             	<?php $pendper =($pend/$sum)*100;
              echo round($pendper,2); ?>
              	
              	<input type="hidden" name="pnding_unt<?php echo $row->bm.$z;?>" id="pnding_unt<?php echo $row->bm.$z;?>" value="<?=round($pendper,2);?>">
              </td>
                <td>
                		<input type="text" name="amount<?php echo $row->bm.$z;?>" id="amt<?php echo $row->bm.$z;?>" class="form-control am<?php echo $row->bm;?>" readonly>
                </td>


<script>
$("#check<?php echo $cnt.$z;?>").change(function() {

		var pend = $('#pnding_unt<?php echo $row->bm.$z;?>').val();
		var total =0;

		if(pend>0){	
			$(".chk<?php echo $cnt;?>:checked").each(function(){
            var asd=$(this).val();
			      var uint =$('#qtys'+asd).val();
            total += parseInt(uint);
            }); 

           if(total!='')
             {
           $('#qty<?php echo $cnt;?>').val(total);
           }else{
        	 $('#qty<?php echo $cnt;?>').val('');
            }
       
		}
        
}); 

</script>




<script>

		$('#unit_price<?php echo $cnt;?>,#gst_percnt<?php echo $cnt; ?>').keyup(function(){
				var pend = $('#pnding_unt<?php echo $row->bm.$z;?>').val();

				var sum =0;

			 var unitprice = $("#unit_price<?php echo $cnt; ?>").val();
			 	$(".chk<?php echo $cnt;?>:checked").each(function(){

            var asd=$(this).val();

            var uint =$('#qtys'+asd).val();

            var pend = $('#pnding_unt'+asd).val();

            var totalamt = (uint*unitprice)*(pend/100);

          $('#amt'+asd).val(totalamt.toFixed());

          var getdata = $('#amt'+asd).val();
          //alert(getdata);

            sum += parseInt(getdata);         
		
            }); 

  $("#total_amnt<?php echo $cnt; ?>").val(sum);

 var gst = $("#gst_percnt<?php echo $cnt; ?>").val();
  if(gst!='')
				 {
				 var ttlm = $("#total_amnt<?php echo $cnt; ?>").val();
				 
				 var test = (gst*ttlm)/100;
				 //alert(ttl);
				 var test1 = +ttlm+test;
				 $("#gst_val<?php echo $cnt; ?>").val(test);
				 $("#tot_val<?php echo $cnt; ?>").val(test1);

         }

			   });


	$("#gst_percnt<?php echo $cnt; ?>").change(function(){
				 var gst = $("#gst_percnt<?php echo $cnt; ?>").val();
				 
				 var ttlm = $("#total_amnt<?php echo $cnt; ?>").val();
				 
				 var test = (gst*ttlm)/100;
				 //alert(ttl);
				 var test1 = +ttlm+test;
				 $("#gst_val<?php echo $cnt; ?>").val(test);
				 $("#tot_val<?php echo $cnt; ?>").val(test1);
			  	});

			</script>


<script>
	

</script>
             
              </tr>
			<?php $z++;
				     } 
				     ?>
									
									</tbody>
									
								</table>

									</td>
						</tr>
			
<?php 

	$cnt++; } 
?>
 			
 		</tbody>
 	</table>
</div> 
<script>
    $(document).ready(function() {
      $('#choose_all').click(function() {
        $('.chk3').prop('checked', this.checked);

        if ($("#choose_all").is(":checked")) {
				$('.chk31').removeAttr('readonly');
		} 
		else{
				$('.chk31').attr('readonly', 'readonly');
		}
      });
    });
</script>



<!-- <div class="col-lg-12" style="text-align:right;">
<div class="form-group">

</div>
</div> -->



							
							