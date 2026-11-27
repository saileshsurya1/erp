<?php 
	require_once('../auth.php');
	require_once('../config.php');
?>
    <!--Choosen typing select style-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
	<?php
	if(isset($_GET['id'])){
	    $ponum=$_GET['id'];
	} 
	?>

	<?php
	if(isset($_GET['ponum'])){
		$ponum=$_GET['ponum'];
		$chqasgnpoid=$_GET['chqasgnpoid'];
	    $chqisueid=$_GET['chqisueid'];
	    $chqreqid=$_GET['chqreqid'];
	} ?>

	<script type="text/javascript">
		var y =100;
		$(".add_field_button").click(function(e){ //on add input button click
		e.preventDefault();
		$("#dlrtbl > tbody:nth-last-child(2)").append('<tr id="append">'
			+'<td><select class="form-control"  id="prno'+y+'" data-id="'+y+'" name="prno[]" required><?php echo '<option value="">'."--Select PR Number--".'</option>'; if(isset($_GET['id'])){ $sqlqwerty=mysqli_query($con,"SELECT DISTINCT(x.`pr_no`) as pr FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$ponum'"); while($fetchpostn=mysqli_fetch_object($sqlqwerty)){ echo '<option value="'.$fetchpostn->pr.'">'.$fetchpostn->pr.'</option>'; } } if(isset($_GET['ponum'])){  $sqlqwerty=mysqli_query($con,"SELECT DISTINCT(x.`pr_no`) as pr FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$ponum'");  while($fetchpostn=mysqli_fetch_object($sqlqwerty)){ echo '<option value="'.$fetchpostn->pr.'">'.$fetchpostn->pr.'</option>'; } }  ?> </select></td>'
			+'<td><input class="form-control" type="hidden" name="subprnoid[]" id="subprnoid'+y+'" placeholder="Sub PR ID here" readonly><input class="form-control" type="text" name="subprnonm[]" id="subprnonm'+y+'" placeholder="Sub PR Name Here" readonly></td>'
			+'<td><input class="form-control" type="hidden" name="bmsid[]" id="bmsid'+y+'" placeholder="BMS ID here" readonly><input class="form-control" type="text" name="bmsnm[]" id="bmsnm'+y+'" placeholder="BMS Name here" readonly></td>'
			+'<td><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="number" step="0.01" name="pramnt[]" id="pramnt'+y+'" class="form-control" placeholder="PR Amount Here" autocomplete="off" readonly></div></td>'
			+'<td><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="number" step="0.01" name="amnt[]" id="amnt'+y+'" data-id="'+y+'"class="form-control calalwd" placeholder="9699.99" autocomplete="off"></div></td>'
			+'<td align="center"><button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X </button> </td></tr>');

			$("#prno"+y).change(function()
			{ 
			    var did = $(this).attr("data-id");
			    var prno = $("#prno"+did).val();
			    var ponum = $("#ponum").val();
			    //alert(ponum+" "+prno);
			    if( prno != '')
			    {
			        $.ajax({
				        url:"cheqponumdetails.php",
				        data:{prnumb:prno,ponumb:ponum},
				        type:'POST',
				        success:function(hulk)
				        {
				            var sd = $.trim(hulk);
							var tndrinfo = sd.split("#");
							var subprnoid=tndrinfo[0];
				            $("#subprnoid"+did).val(subprnoid);
				            var subprnonm=tndrinfo[1];
				            $("#subprnonm"+did).val(subprnonm);
				            var bmsid=tndrinfo[2];
				            $("#bmsid"+did).val(bmsid);
				            var bmsnm=tndrinfo[3];
				            $("#bmsnm"+did).val(bmsnm);
							var pramnt=tndrinfo[4];
							$("#pramnt"+did).val(pramnt);
				        }
			        });
			    }
	        });

			$("#amnt"+y).keyup(function(){
			    ttlamnt();
			});

			$("#amnt"+y).focusout(function(){
				var did = $(this).attr("data-id");
				var amnt = $("#amnt"+did).val();
				var pramnt = $("#pramnt"+did).val();
				//alert("Amount = "+amnt+"pr amount = "+pramnt);
				if(parseFloat($("#amnt"+did).val()) > parseFloat($("#pramnt"+did).val()))
				{
					$('#amnt'+did).css("border","2px solid red").css("color","red").focus();
					alert("Entered amount cannot be greater than PR amount ");
					$('#add,#addone,#update').prop('disabled',true);  //css("display","block");
				}else{
					$('#amnt').css("border","2px solid lightgrey").css("color","black");
					$('#add,#addone,#update').prop('disabled',false);
				}
			});
            y++;
		});
		$("#dlrtbl").on("click","#remove_field", function(e){ //user click on remove text
		    e.preventDefault();
		    $(this).closest('tr').remove();
		    ttlamnt();
		});
	</script>

	<input type="hidden" name="ordernumber" id="ordernumber" value="<?php if(isset($_GET['id'])){ echo $id; } ?>"  >

	<input type="hidden" class="form-control" name="ponum" id="ponum"  value="<?php echo $ponum; ?>">

	<input type="hidden" class="form-control" name="coltn" id="coltn"  value="<?php echo $coltn; ?>">


	<table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
		<thead>
			<tr>
				<th style="text-align: center;">PR Number</th>
		        <th style="text-align: center;">Sub PR</th>
		        <th style="text-align: center;">BMS</th>
		        <th style="text-align: center;">PR Amount</th>
		        <th style="text-align: center;">Amount</th>
		        <th style="text-align: center;">Action</th>
			</tr>
		</thead>
		<tbody class="input_fields_wrap">
			<?php 
			if(isset($_GET['id'])){
				//echo "SELECT DISTINCT(x.`pr_no`) as pr FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$ponum'"; ?>
			<tr>
				<td style="text-align: center;">
					<select class="form-control" name="prno[]" id="prno" required>
						<?php
						echo '<option value="">'."--SELECT PR Number--".'</option>';
						if(isset($_GET['id']))
						{
							$sqlqwerty=mysqli_query($con,"SELECT DISTINCT(x.`pr_no`) as pr FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$ponum'");
							while($fetchpostn=mysqli_fetch_object($sqlqwerty))
							{
								echo '<option value="'.$fetchpostn->pr.'">'.$fetchpostn->pr.'</option>';
							}
						} ?>
					</select>
	            </td>
				<td style="text-align: center;">
					<input class="form-control" type="hidden" name="subprnoid[]" id="subprnoid" placeholder="Sub PR ID here" readonly>
					<input class="form-control" type="text" name="subprnonm[]" id="subprnonm" placeholder="Sub PR Name Here" readonly>
	                <!-- <select class="form-control" id="subprno" name="subprno[]" readonly> 
	                <option>Select Sub-PR Number</option>
	                </select> -->
	            </td>
			    <td style="text-align: center;">
			      	<input class="form-control" type="hidden" name="bmsid[]" id="bmsid" placeholder="BMS ID here" readonly>
			      	<input class="form-control" type="text" name="bmsnm[]" id="bmsnm" placeholder="BMS Name here" readonly>
			        <!-- <select class="form-control" id="bms" name="bms[]">
			              <option>Select BMS</option>
			        </select> -->
			    </td>
			    <td style="text-align: center;">
			        <div class="input-group">
				        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
				        <input type="number" step="0.01" name="pramnt[]" id="pramnt" class="form-control" placeholder="PR Amount Here" autocomplete="off" readonly>
			        </div>
			    </td>
			    <td style="text-align: center;">
			        <div class="input-group">
			            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
			            <input type="number" step="0.01" name="amnt[]" id="amnt" class="form-control calalwd" placeholder="9699.99" autocomplete="off">
			        </div>
			    </td>
		        <td style="color: blue;" align="center">
		            <button class="btn btn-primary btn-xs add_field_button">+</button>
		        </td> 
	        </tr>
	        <?php 
	        } ?>
	        <?php 	
            if(isset($_GET['ponum'])){
				$ponum=$_GET['ponum'];
				$chqasgnpoid=$_GET['chqasgnpoid'];
				$chqisueid=$_GET['chqisueid'];
				$chqreqid=$_GET['chqreqid'];
				$sqlquery=mysqli_query($con,"SELECT x.*,y.`spname`,z.`sub_bms` FROM `chq_asgn_po_apnd` x,prj_subproject y ,prj_sub_bms z WHERE x.`chq_asgn_po_id`='$chqasgnpoid' and x.`sub_pr`=y.`id` and x.`bms`=z.`id` ");
				$i=1;
				$t=200;
				$z=1;
				$ttlpramnt=0;
	            while($data=mysqli_fetch_object($sqlquery))
	            {  ?>
				    <tr>
				        <td style="text-align: center;">
						    <select class="form-control" name="prno[]" id='<?php echo "prno$t"; ?>' required>
						        <?php
								echo '<option value="'.$data->pr_no.'">'.$data->pr_no.'</option>';
								echo '<option value="">'."--SELECT PR Number--".'</option>';
								if(isset($_GET['ponum'])){
									$sqlqwerty=mysqli_query($con,"SELECT DISTINCT(x.`pr_no`) as pr FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$ponum'");
									while($fetchpostn=mysqli_fetch_object($sqlqwerty)){
										echo '<option value="'.$fetchpostn->pr.'">'.$fetchpostn->pr.'</option>';
									}
								}
						        ?>
						    </select>
	                    </td>
						<td style="text-align: center;">
							<input type="hidden" class="form-control" value="<?php echo  $data->sub_pr; ?>" name="subprnoid[]" id='<?php echo "subprnoid$t"; ?>' readonly>
							<input type="text" class="form-control" value="<?php echo $data->spname; ?>" name="subprnonm[]" id='<?php echo "subprnonm$t"; ?>' readonly>
			                <!--<select class="form-control" id="subprno" name="subprno[]"> 
				      			<?php
				      			//echo '<option value="'.<?php $data->sub_pr.'">'.<?php $data->spname.'</option>'; 
				      			?>
			                </select> -->
			            </td>

						<script type="text/javascript">
							$("#prjnm<?php  echo $t; ?>").change(function()
							{
								var prjnm = $("#prjnm<?php echo $t; ?>").val();
								var edit_suplr_pty = $("#edit_suplr_pty").val();
								var org=$("#org").val();
								if( prjnm != '' && edit_suplr_pty != ''){
									$.ajax(
									{
										url:"get_po.php",
										data:{prjj:prjnm,supl:edit_suplr_pty,org:org},
										type:'POST',
										success:function(response)
										{
											var resp = $.trim(response);
											$("#po<?php echo $t; ?>").html(resp);
										}
									})
								}
							});

							$("#prno<?php echo $t; ?>").change(function(){
							    // var state = $(this).val();
							    var prno = $("#prno<?php echo $t; ?>").val();
							    var ponum = $("#ponum").val();
							    var empti='';
							    //alert(prno);
							    if( prno != ''){
							        $.ajax({
							            url:"cheqponumdetails.php",
							            data:{prnumb:prno,ponumb:ponum},
							            type:'POST',
							            success:function(hulk)
							            {
								            var sd = $.trim(hulk);
								            var tndrinfo = sd.split("#");
											//$("#subprno").html(tndrinfo[0]);
											//$("#bms").html(tndrinfo[1]);
											//$("#pramnt").html(tndrinfo[2]);
											//alert(" tndrinfo "+tndrinfo+" ");
								            var subprnoid=tndrinfo[0];
								            $("#subprnoid<?php echo $t; ?>").val(subprnoid);
								            var subprnonm=tndrinfo[1];
								            $("#subprnonm<?php echo $t; ?>").val(subprnonm);
								            var bmsid=tndrinfo[2];
								            $("#bmsid<?php echo $t; ?>").val(bmsid);
								            var bmsnm=tndrinfo[3];
								            $("#bmsnm<?php echo $t; ?>").val(bmsnm);
								            var pramnt=tndrinfo[4];
								            //alert(pramnt);
								            $("#pramnt<?php echo $t; ?>").val(pramnt);
							            }
							        });
							    }else{
							      	$("#subprnoid<?php echo $t; ?>").val(empti);
							        $("#subprnonm<?php echo $t; ?>").val(empti);
						            $("#bmsid<?php echo $t; ?>").val(empti);
						            $("#bmsnm<?php echo $t; ?>").val(empti);
						            $("#pramnt<?php echo $t; ?>").val(empti);
							    }
							});
                        </script>
					    <td style="text-align: center;">
					      	<input type="hidden" class="form-control"  value="<?php echo $data->bms; ?>" name="bmsid[]" id='<?php echo "bmsid$t"; ?>'  readonly>
					      	<input type="text" class="form-control" value="<?php echo $data->sub_bms; ?>" name="bmsnm[]" id='<?php echo "bmsnm$t"; ?>'  readonly>

					    </td>
				      	<td style="text-align: center;">
				      		<div class="input-group">
				                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
				                <input type="number" name="pramnt[]" id='<?php echo "pramnt$t"; ?>' class="form-control" placeholder="PR Amount Here" value="<?php echo $data->pr_amount; ?>" autocomplete="off" readonly>
				            </div>
				        </td>
					    <td style="text-align: center;">
					        <div class="input-group">
					            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
					            <input type="number" step="0.01" name="amnt[]" id='<?php echo "amnt$t"; ?>'  data-id='<?php echo $t; ?>' class="form-control calalwd" value="<?php $amntperpr=$data->enter_amount; $ttlpramnt=$ttlpramnt+$amntperpr; echo $amntperpr; ?>" autocomplete="off">
					        </div>
					    </td>
						<script type="text/javascript">
						    $(document).ready(function(){
								$("#amnt<?php echo  $t; ?>").keyup(function(){		
									ttlamnt();
								});
								$("#amnt<?php echo  $t; ?>").focusout(function(){
									var amnt = $("#amnt<?php echo  $t; ?>").val();
									var pramnt = $("#pramnt<?php echo  $t; ?>").val();
									if(parseFloat($("#amnt<?php echo  $t; ?>").val()) > parseFloat($("#pramnt<?php echo  $t; ?>").val()))
								    {
								        $("#amnt<?php echo  $t; ?>").css("border","2px solid red").css("color","red").focus();
								        alert("Entered amount cannot be greater than PR amount ");
								        $('#add,#addone,#update').prop('disabled',true);  //css("display","block");
								    }else{
								    	$("#amnt<?php echo  $t; ?>").css("border","2px solid lightgrey").css("color","black");
								    	$('#add,#addone,#update').prop('disabled',false);
								    }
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

												$.ajax({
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
					    <td style="color: blue;" align="center">
					        <?php if($z==1){  ?>
					        	<button class="btn btn-primary btn-xs add_field_button">+</button>
					        <?php }else{ ?>
					            <button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X 
					            </button>
					        <?php } ?>
					    </td>
	                </tr>
		
	            <?php 
	            $z++; $t++; 
	            } 
	        } ?>

		</tbody>
		<tfoot>
			<tr>
				<th style="text-align: center;" colspan="4">Total</th>

	            <td>
		      		<div class="input-group">
		                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
		                <input type="number" step="0.01" name="ttlamnt" id="ttlamnt" class="form-control" placeholder="9699.99" value="<?php if(isset($_GET['ponum'])){ echo $ttlpramnt; } ?>" autocomplete="off" readonly>

			            <?php if(isset($_GET['ponum'])){ ?>

			              <!-- other record total amount-->
			             <?php /*
			              echo "SELECT sum(ttlpramnt) as ttlinsrtdamnt FROM chq_asgn_po where id<>'$chqasgnpoid' and chq_isue_id='$chqisueid' and chq_rq_id='$chqreqid'";
			              $qry=mysqli_query($con,"SELECT sum(ttlpramnt) as ttlinsrtdamnt FROM chq_asgn_po where id<>'$chqasgnpoid' and chq_isue_id='$chqisueid' and chq_rq_id='$chqreqid'");
				              $dataqry=mysqli_fetch_object($qry);
				              $ttlinsrtdamnt=$dataqry->ttlinsrtdamnt;
			              */?>
			              <!-- <input type="number" step="0.01" name="ttlinsrtdamnt" id="ttlinsrtdamnt" class="form-control" placeholder="9699.99" value="<?php /* if(isset($_GET['ponum'])){ echo $ttlinsrtdamnt; } */?>" autocomplete="off" readonly> -->
			       
			              <!-- cheque amount given-->
			              <!--<input type="number" step="0.01" name="ttlamnt" id="ttlamnt" class="form-control" placeholder="9699.99" value="<?php /* if(isset($_GET['ponum'])){ echo $ttlpramnt; } */?>" autocomplete="off" readonly> -->
			            <?php } ?>
		        	</div>
		        </td>

	            <td></td> 
			</tr>   
		</tfoot>
	</table>

	<script>
		$("#amnt").keyup(function(){
			ttlamnt();
		});

		//
		$("#amnt").focusout(function(){
			var amnt = $("#amnt").val();
			var pramnt = $("#pramnt").val();
			//alert("Amount = "+amnt+"pr amount = "+pramnt);
			if(parseFloat($("#amnt").val()) > parseFloat($("#pramnt").val()))
		    {
		        $('#amnt').css("border","2px solid red").css("color","red").focus();  // .css("border","2px solid red");
		        //alert("Entered amount cannot be greater than PR amount ");
		        $('#add,#addone,#update').prop('disabled',true);  //css("display","block");
		    }else{
		    	$("#amnt").css("border","2px solid lightgrey").css("color","black");
		    	$('#add,#addone,#update').prop('disabled',false);
		    }
		});



		function ttlamnt(){
		    var getdata= 0;
		    $(".calalwd").each(function()
		    {
		        getdata += +$(this).val();
		    });
		    var getdata=getdata.toFixed(2);
		    //var nwamnt = nwamnt.toFixed(2);
		    $("#ttlamnt").val(getdata);
		}

	    $("#prno").change(function(){
		    // var state = $(this).val();
		    var prno = $("#prno").val();
		    var ponum = $("#ponum").val();
		    //alert(prno);
		    if( prno != ''){
		        $.ajax({
		            url:"cheqponumdetails.php",
		            data:{prnumb:prno,ponumb:ponum},
		            type:'POST',
		            success:function(hulk)
		            {
		              var sd = $.trim(hulk);
		              var tndrinfo = sd.split("#");
		              var subprnoid=tndrinfo[0];
		              $("#subprnoid").val(subprnoid);
		              var subprnonm=tndrinfo[1];
		              $("#subprnonm").val(subprnonm);
		              var bmsid=tndrinfo[2];
		              $("#bmsid").val(bmsid);
		              var bmsnm=tndrinfo[3];
		              $("#bmsnm").val(bmsnm);
		              var pramnt=tndrinfo[4];
		              $("#pramnt").val(pramnt);
		            }
		        });
		    }
		});
	</script>
