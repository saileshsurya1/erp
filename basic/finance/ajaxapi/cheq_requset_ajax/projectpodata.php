<?php 
	require_once('../../../auth.php'); 
	require_once('../../../config.php');
?>
  
    <script>
		$(function(){    
		    $('#prjnm,#po').select2();
		});
    </script>
<?php
    if(isset($_GET['suplr_pty']))
    {
		$suplr_pty=$_GET['suplr_pty'];  //orgnsn
		$orgnsn=$_GET['orgnsn'];
    ?>
		<input type="hidden" name="pty" id="pty" value="<?php echo $suplr_pty; ?>">
		<input type="hidden" name="org" id="org" value="<?php echo $orgnsn; ?>">
    <?php 
    } 

	if(isset($_GET['edit_suplr_pty'])  &&  isset($_GET['edit_id'])  ){   //edit_suplr_pty   edit_ordrno
		$edit_suplr_pty=$_GET['edit_suplr_pty'];
		$orgnsn=$_GET['orgnsn'];
		?>
		<input type="hidden" name="edit_suplr_pty" id="edit_suplr_pty" value="<?php echo $edit_suplr_pty; ?>">
		<input type="hidden" name="org" id="org" value="<?php echo $orgnsn; ?>">
		<?php
	} ?>

	<script>
	    $(function(){
		    $('#datepicker1').datetimepicker({
		        format:'YYYY-MM-DD',
		    });
	    });
	</script>
	<script type="text/javascript">
		var y =100;
		$(".add_field_button").click(function(e){ //on add input button click
			e.preventDefault();
			$("#dlrtbl > tbody:nth-last-child(2)").append('<tr id="append">'
				+'<td><select class="form-control prjnm"  id="prjnm'+y+'" data-id="'+y+'" name="prjnm[]" required><?php  if(isset($_GET['suplr_pty']) ){ $sqlqwerty=mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_po_order` x,`prj_project` y WHERE x.`status`='1' AND x.`prj_id`=y.`id` AND x.`supl_name`='$suplr_pty' GROUP BY y.`id`"); if(mysqli_num_rows($sqlqwerty) > 0) { echo '<option value="">'."--Select Project--".'</option>'; while($fetchpostn=mysqli_fetch_object($sqlqwerty)){ echo '<option value="'.$fetchpostn->prj_id.'">'.$fetchpostn->pname.'</option>'; } } } if(isset($_GET['edit_suplr_pty'])  &&  isset($_GET['edit_id'])  ){ $sqlqwerty=mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_po_order` x,`prj_project` y WHERE x.`status`='1' AND x.`prj_id`=y.`id` AND x.`supl_name`='$edit_suplr_pty' GROUP BY y.`id`"); if(mysqli_num_rows($sqlqwerty) > 0) { echo '<option value="">'."--Select Project--".'</option>';  while($fetchpostn=mysqli_fetch_object($sqlqwerty)){ echo '<option value="'.$fetchpostn->prj_id.'">'.$fetchpostn->pname.'</option>'; } } } ?> </select></td>'
				+'<td><select class="form-control po" name="po[]" id="po'+y+'" data-id="'+y+'" required><option value="" selected>--Select PO--</option></select><input type="hidden" name="prj_po_order_pounid[]" id="prj_po_order_pounid'+y+'"></td>'
				+'<td><input type="text" class="form-control calalamnt totl_po_amnt" name="totl_po_amnt[]" id="totl_po_amnt'+y+'" readonly required></td>'

				+'<td align="center"><button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X </button> </td></tr>');
							
			

			

			$("#prjnm"+y).change(function(){  
				var org=$("#org").val();
				var did = $(this).attr("data-id");
		        var prjnm = $("#prjnm"+did).val();
		        //alert(prjnm);
		        <?php if(isset($_GET['suplr_pty'])){ ?>
		  			var pty = $("#pty").val();
		        <?php }else{ ?>
		    	    var pty = $("#edit_suplr_pty").val();
		        <?php } ?>
	            if( prjnm != '' && pty != '' ){
		            $.ajax({
			            url:"ajaxapi/cheq_requset_ajax/get_po.php",
			            data:{prjj:prjnm,supl:pty,org:org},
			            type:'POST',
			            success:function(response){                  
			                var resp = $.trim(response);
			                $("#po"+did).html(resp);
			            }
		            });
	            }
	            else{
		        	$("#po"+did).html('');
			    	$("#totl_po_amnt"+did).val('');
			    	$('#prj_po_order_pounid'+did).val('');
			    	//$("#ttleamnt").val('');
	            }
	        });
			
			$("#po"+y).change(function(){
                var prjnm = $("#prjnm"+y).val();
			    var poid = $(this).attr("data-id");
	            var po_nm = $("#po"+poid).val();
			    if( prjnm != '' && po_nm != ''){
				    $.ajax({
				        url:"ajaxapi/cheq_requset_ajax/get_po_amtdtls.php",
				        data:{po_nm:po_nm },
				        type:'POST',
				        success:function(response){
				            // var resp = $.trim(response);
				            // $("#totl_po_amnt"+poid).val(resp);

				            var resp = $.trim(response);
				            var str = resp;
	                        var orderinfo = str.split("*");
				            $("#totl_po_amnt"+poid).val(orderinfo[0]);
				            $('#prj_po_order_pounid'+poid).val(orderinfo[1]);
				            ttlamnt();
				        }
				    });
			    }
			    else{
				    $("#totl_po_amnt"+poid).val('');
				    $('#prj_po_order_pounid'+poid).val('');
				    //$("#ttleamnt"+poid).val('');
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

	<input type="hidden" name="ordernumber" id="ordernumber" value="<?php if(isset($_GET['suplr_pty'])){ echo $suplr_pty; } ?>"  >

	<input type="hidden" class="form-control" name="odrno" id="odrno"  value="<?php  echo $odrno;   ?>">
	<input type="hidden" class="form-control" name="ordernoid" id="ordernoid"  value="<?php  if(isset($_GET['suplr_pty']))	{  echo $orderid; } if(isset($_GET['edit_suplr_pty']) && isset($_GET['edit_id']) ) { $odrno=$_GET['ordrno']; echo $odrno; }  ?>">
	<input type="hidden" class="form-control" name="coltn" id="coltn"  value="<?php  echo $coltn;   ?>">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
			<thead>
				<tr>
					<th width="30%">Project</th>
					<th width="30%">PO No.</th>
					<th width="30%">Amount</th>
					<th width="10%">Actions</th>
				</tr>
			</thead>
			<tbody class="input_fields_wrap">
				<?php 	
				if(isset($_GET['suplr_pty'])){?>
				<tr>
					<td width="30%">
						<select class="form-control prjnm" name="prjnm[]" id="prjnm" required>
						   <?php		
						    $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_po_order` x,`prj_project` y WHERE x.`status`='1' AND x.`prj_id`=y.`id` AND x.`supl_name`='$suplr_pty' GROUP BY y.`id`"); 
							if(mysqli_num_rows($sql_fetchs) > 0) {
								echo "<option value=''>--- Pick A Project ---</option>";
								while ($row = mysqli_fetch_object($sql_fetchs)) { 
									echo "<option value='" .$row->prj_id."'>" .$row->pname."</option>";
								}
							}else{	?>
							    <option value="">--No Project--</option>
						    <?php 
						    } ?>
						</select>
		            </td>
			        <td width="30%">
			      	    <select class="form-control po" name="po[]" id="po" required>
			      	    	<option value="" selected>--Select PO--</option>
			      	    </select>
			      	    <input type="hidden" name="prj_po_order_pounid[]" id="prj_po_order_pounid">
			        </td>
			        <td width="30%">
			        	<input type="text" class="form-control calalamnt totl_po_amnt" name="totl_po_amnt[]" id="totl_po_amnt" readonly required>
			        </td>
					<td align="center" style="display: none;" width="10%">
						<button class="btn btn-primary btn-xs add_field_button">+</button>
		            </td>
		        </tr>
		        <?php 
		        } 

				if(isset($_GET['edit_suplr_pty'])  &&  isset($_GET['edit_id'])  )
				{

					$edit_suplr_pty=$_GET['edit_suplr_pty'];
					$edit_id=$_GET['edit_id'];
					$sqlquery=mysqli_query($con,"SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x,prj_project y WHERE x.`chq_rqentryid`='$edit_id' and x.`project`=y.`id` ");
					$i=1;
					$t=200;
					$z=1;
					$totlsngleamnt=0;
					while($data=mysqli_fetch_object($sqlquery))
					{
				    ?>
						<tr id="append">
							<td>
								<select class="form-control prjnm" name="prjnm[]" id='<?php echo "prjnm$t"; ?>' required>
									<?php
									echo '<option value="'.$data->project.'">'.$data->pname.'</option>';
									$sqlqwerty=mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_po_order` x,`prj_project` y WHERE x.`status`='1' AND x.`prj_id`=y.`id` AND x.`supl_name`='$edit_suplr_pty' GROUP BY y.`id` ");
									if(mysqli_num_rows($sqlqwerty) > 0)
									{
										echo "<option value=''>--- Pick A Project ---</option>";
										while ($row = mysqli_fetch_object($sqlqwerty)) { 
											echo "<option value='".$row->prj_id."'>" .$row->pname."</option>";
										}
									}else{ ?>
										<option value="">--No Project--</option>
									<?php } ?>
					            </select>
					        </td>
							<script type="text/javascript">
								$("#prjnm<?php  echo $t; ?>").change(function()
								{
									var prjnm = $("#prjnm<?php echo $t; ?>").val();
									var edit_suplr_pty = $("#edit_suplr_pty").val();
									var org=$("#org").val();
									if( prjnm != '' && edit_suplr_pty != '')
									{
										$.ajax(
										{
											url:"ajaxapi/cheq_requset_ajax/get_po.php",
											data:{prjj:prjnm,supl:edit_suplr_pty,org:org},
											type:'POST',
											success:function(response)
											{
												var resp = $.trim(response);
												$("#po<?php echo $t; ?>").html(resp);
											}
										})
									}
									$("#po<?php echo $t; ?>").html('');
			    	                $("#totl_po_amnt<?php echo $t; ?>").val('');
			    	                $("#prj_po_order_pounid<?php echo $t; ?>").val('');

			    	                $("#totl_chqe_amnt<?php echo $t; ?>").val(''); 
			    	                //$("#ttleamnt").val('');
								});

	                            ///- get po amount
								$("#po<?php  echo $t; ?>").change(function(){
									var prjnm= $("#prjnm<?php  echo $t; ?>").val();
									var po_nm = $(this).val();
									var pty = $("#edit_suplr_pty").val();
									//alert(" prjnm = "+prjnm+" po = "+po_nm);
								    if( prjnm != '' && po_nm != ''){
									    $.ajax(
									    {
									        url:"ajaxapi/cheq_requset_ajax/get_po_amtdtls.php",
									        data:{action:"get_po_usedamnt",po_nm:po_nm,prj_id:prjnm,party_nm:pty },
									        type:'POST',
									        success:function(response){
									            var resp = $.trim(response);
									            var str = resp;
						                        var orderinfo = str.split("*");
									            $("#totl_po_amnt<?php  echo $t; ?>").val(orderinfo[0]);
									            $("#totl_chqe_amnt").val(orderinfo[0]);
									            $('#prj_po_order_pounid<?php  echo $t; ?>').val(orderinfo[1]);
									            $('#totl_used_amt').val(orderinfo[2]);
									            $('#remen_chqe_amt').val(orderinfo[0]-orderinfo[2]);
									            ttlamnt();
									        }
									    });
								    }
								    else{
								        $("#totl_po_amnt<?php  echo $t; ?>").val('');
								        $("#totl_chqe_amnt").val('');
								        $('#prj_po_order_pounid<?php  echo $t; ?>').val('');
								        //$('#totl_used_amt').val('');
								        //$("#ttleamnt").val('');
								    }
								});
							</script>
							
			                <td>
			                	<?php 
			                	/*echo "SELECT prj_pord.unique_id,prj_pord.po_no, pur_poturm.chque_amnt FROM `prj_po_order` prj_pord 
								            LEFT JOIN `pur_po_terms` pur_poturm ON prj_pord.unique_id=pur_poturm.unique_id
								            WHERE pur_poturm.chque_amnt!='0' AND prj_pord.po_acceptance_status = '1' AND prj_pord.prj_id='$data->project' AND prj_pord.supl_name='$edit_suplr_pty' AND prj_pord.org_id='$orgnsn'";*/
								?>

						    	<select class="form-control po" name="po[]" id='<?php echo "po$t"; ?>' required>
						    		<?php 
						    		
	                                /*$sql = mysqli_query($con,"SELECT prj_pord.unique_id,prj_pord.po_no, pur_poturm.chque_amnt FROM `prj_po_order` prj_pord 
							            LEFT JOIN `pur_po_terms` pur_poturm ON prj_pord.unique_id=pur_poturm.unique_id
							            WHERE pur_poturm.chque_amnt!='0' AND prj_pord.po_acceptance_status = '1' AND prj_pord.prj_id='$data->project' AND prj_pord.supl_name='$edit_suplr_pty' AND prj_pord.po_no NOT IN (SELECT chqreqapnd.pono FROM `chq_rqentry` chqentry RIGHT JOIN `chq_rqentry_apnd` chqreqapnd ON chqentry.id=chqreqapnd.chq_rqentryid WHERE chqentry.aprvl_status!='4' AND chqreqapnd.pono!='$data->pono')");*/
							        //$sql = mysqli_query($con,"SELECT unique_id,po_no FROM `prj_po_order` WHERE `status`='1' AND `prj_id`='$prjid' AND `supl_name`='$splrid'");
                                    
								    $sql = mysqli_query($con,"SELECT prj_pord.unique_id,prj_pord.po_no, pur_poturm.chque_amnt FROM `prj_po_order` prj_pord 
								            LEFT JOIN `pur_po_terms` pur_poturm ON prj_pord.unique_id=pur_poturm.unique_id
								            WHERE pur_poturm.chque_amnt!='0' AND prj_pord.po_acceptance_status = '1' AND prj_pord.prj_id='$data->project' AND prj_pord.supl_name='$edit_suplr_pty' AND prj_pord.org_id='$orgnsn'");

	                                echo "<option value=''>--- Select PO ---</option>";
								    while($row = mysqli_fetch_object($sql)) {
								    	if($row->po_no == $data->pono)$selected ='selected';
								    	else $selected ='';
								      echo "<option value='".$row->unique_id."' ".$selected.">".$row->po_no."</option>";
								    }

						    		?>

						    	</select>
						    	<input type="hidden" name="prj_po_order_pounid[]" id="prj_po_order_pounid<?php echo "$t"; ?>" value="<?=$data->pono?>">
						    </td>
						    <!-- <script>
								/// calculate  Amount  starts here
								$("#po<?php echo $t; ?>").change(function(){
									var prjnm= $("#prjnm<?php echo $t; ?>").val();
									var po_nm = $(this).val();
									//alert(po_nm);
									//alert(" prjnm = "+prjnm+" po = "+po_nm);
								    if( prjnm != '' && po_nm != ''){
									    $.ajax(
									    {
									        url:"ajaxapi/cheq_requset_ajax/get_po_amtdtls.php",
									        data:{po_nm:po_nm },
									        type:'POST',
									        success:function(response){
									            // var resp = $.trim(response);
									            // $("#totl_po_amnt<?php echo $t; ?>").val(resp);
									            var resp = $.trim(response);
									            var str = resp;
						                        var orderinfo = str.split("*");
									            $("#totl_po_amnt<?php echo $t; ?>").val(orderinfo[0]);
									            $("#prj_po_order_pounid<?php echo $t; ?>").val(orderinfo[1]);
									            ttlamnt();
									        }
									    });
								    }
								    else{
								        $("#totl_po_amnt<?php echo $t; ?>").val('');
								        $("#prj_po_order_pounid<?php echo $t; ?>").val('');
								        //$("#ttleamnt").val('');
								    }
								});
							</script> -->
						    <td>
					        	<input type="text" class="form-control calalamnt totl_po_amnt" name="totl_po_amnt[]" id="totl_po_amnt<?php echo $t; ?>" value="<?php echo $data->totl_po_amnt; $snglamnt=$data->totl_po_amnt; $totlsngleamnt=$totlsngleamnt+$snglamnt;?>" readonly required>
					        </td>
							<td align="center" style="display: none;">
								<?php if($z==1){ ?>
								<button class="btn btn-primary btn-xs add_field_button">+</button>
								<?php }else{ ?>
								<button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X </button>
								<?php } ?>
							</td>
				        </tr>
						<?php  
						$totl_chqe_amnt = $data->totl_po_amnt;

						//- get used ammount of chequest request
                       /* echo "SELECT SUM(x.`amount`) AS allamount,x.`prtynm`,y.pono FROM `chq_rqentry` x LEFT JOIN `chq_rqentry_apnd` y ON x.id=y.chq_rqentryid WHERE x.`aprvl_status`!='4' AND x.`prpsnm`='1' AND y.project='$data->project' AND y.prj_po_order_pounid='$data->prj_po_order_pounid' AND x.id='$edit_id' ";*/
						
				        $get_chq_usdamt = mysqli_query($con, "SELECT SUM(x.`amount`) AS allamount,x.`prtynm`,y.pono FROM `chq_rqentry` x LEFT JOIN `chq_rqentry_apnd` y ON x.id=y.chq_rqentryid WHERE x.`aprvl_status`!='4' AND x.`prpsnm`='1' AND y.project='$data->project' AND y.prj_po_order_pounid='$data->prj_po_order_pounid'AND x.id!='$edit_id' ");
				        if($get_chq_usdamt->num_rows > 0){
				            $ftch_chq_usdamt = $get_chq_usdamt->fetch_object();
				            if($ftch_chq_usdamt->allamount !='')$used_amnt = $ftch_chq_usdamt->allamount;
				            else $used_amnt = '0'; 
				        }else{
				           $used_amnt = '0'; 
				        }
				        $remain_amnt =$totl_chqe_amnt-$used_amnt;
						$t++;
						$z++; 
					} 
				} 
				?>		
			</tbody>
			<tfoot>
				<tr>
					<td><p>Cheque Amount</p><input type="text" class="form-control" name="totl_chqe_amnt" id="totl_chqe_amnt" readonly value="<?php echo $totl_chqe_amnt;?>"></td>
					<td><p>Request Amount</p><input type="text" class="form-control" name="totl_used_amt" id="totl_used_amt" readonly value="<?php echo $used_amnt; ?>"></td>
					<td><p>Remaining Cheque Amount</p><input type="text" class="form-control" name="remen_chqe_amt" id="remen_chqe_amt" readonly value="<?php echo $remain_amnt;?>"></td>
					<!-- <td colspan="4">
						<div style="float: right;"><p>Total</p><input type="text" name="ttleamnt" id="ttleamnt" readonly ></div>
					</td> -->
				</tr>
			</tfoot>
		</table>
    </div>
    <script>
    	function ttlamnt()
		{
		    var getdata= 0;
		    $(".calalamnt").each(function()
		    {
		      getdata += +$(this).val();
		    });
		    var getdata = getdata.toFixed(2);
		    $("#ttleamnt").val(getdata);
		}
		/// calculate  % , ADL , Amount , Total , amount starts here
		$("#prjnm").change(function(){
			var org=$("#org").val();
			//alert(" org = "+org);
			 var  prjnm= $("#prjnm").val();
			 var pty = $("#pty").val();
			 //alert(" prjnm = "+prjnm+" pty = "+pty);
		    if( prjnm != '' && pty != '')
		    {
			    $.ajax(
			    {
			        url:"ajaxapi/cheq_requset_ajax/get_po.php",
			        data:{prjj:prjnm,supl:pty,org:org},
			        type:'POST',
			        success:function(response){
			            var resp = $.trim(response);
			            $("#po").html(resp);
			        }
			    });
		    }
		    else{
		    	("#po").html('');
		    	$("#totl_po_amnt").val('');
		    	$("#totl_chqe_amnt").val('');
		    	$('#prj_po_order_pounid').val('');
		    	$('#totl_used_amt').val('');
		    }
		});
	</script>
	<script>
		/// calculate  Amount  starts here
		$("#po").change(function(){
			var prjnm= $("#prjnm").val();
			var po_nm = $(this).val();
			var pty = $("#pty").val();
			//alert(" prjnm = "+prjnm+" po = "+po_nm);
		    if( prjnm != '' && po_nm != ''){
			    $.ajax(
			    {
			        url:"ajaxapi/cheq_requset_ajax/get_po_amtdtls.php",
			        data:{action:"get_po_usedamnt",po_nm:po_nm,prj_id:prjnm,party_nm:pty },
			        type:'POST',
			        success:function(response){
			            var resp = $.trim(response);
			            var str = resp;
                        var orderinfo = str.split("*");
			            $("#totl_po_amnt").val(orderinfo[0]);
			            $("#totl_chqe_amnt").val(orderinfo[0]);
			            $('#prj_po_order_pounid').val(orderinfo[1]);
			            $('#totl_used_amt').val(orderinfo[2]);
			            $('#remen_chqe_amt').val(orderinfo[0]-orderinfo[2])
			            ttlamnt();
			        }
			    });
		    }
		    else{
		        $("#totl_po_amnt").val('');
		        $("#totl_chqe_amnt").val('');
		        $('#prj_po_order_pounid').val('');
		        $('#totl_used_amt').val('');
		        //$("#ttleamnt").val('');
		    }
		});
		$(document).ready(function(){
            ttlamnt();
		});
	</script>
	
	