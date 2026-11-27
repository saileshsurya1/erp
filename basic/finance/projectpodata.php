<?php 
	require_once('../auth.php'); 
	require_once('../config.php');
?>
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
			+'<td><select class="form-control po" name="po[]" id="po'+y+'" data-id="'+y+'" required><option value="" selected>--Select PO--</option></select></td>'
			+'<td><input type="text" class="form-control calalamnt totl_po_amnt" name="totl_po_amnt[]" id="totl_po_amnt'+y+'" readonly required></td>'

			+'<td align="center"><button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X </button> </td></tr>');
							
			

			

			$("#prjnm"+y).change(function()
			{  var org=$("#org").val();

		     var did = $(this).attr("data-id");
		     var prjnm = $("#prjnm"+did).val();
		     //alert(prjnm);
		  <?php if(isset($_GET['suplr_pty'])){ ?>
		  			var pty = $("#pty").val();
		    <?php }else{ ?>
		    	  var pty = $("#edit_suplr_pty").val();
		    <?php } ?>
	        if( prjnm != '' && pty != '' ){
	          $.ajax(
	          {
	            url:"get_po.php",
	            data:{prjj:prjnm,supl:pty,org:org},
	            type:'POST',
	            success:function(response)
	            {                  
	              var resp = $.trim(response);
	              $("#po"+did).html(resp);
	            }
	          });
	        }
	      });
			
				$("#po"+y).change(function(){
                    var prjnm = $("#prjnm"+y).val();
				    var poid = $(this).attr("data-id");
		            var po_nm = $("#po"+poid).val();
				    if( prjnm != '' && po_nm != ''){
					    $.ajax(
					    {
					        url:"get_po_amtdtls.php",
					        data:{po_nm:po_nm },
					        type:'POST',
					        success:function(response){
					            var resp = $.trim(response);
					            $("#totl_po_amnt"+poid).val(resp);
					            ttlamnt();
					        }
					    });
				    }
				    else{
					    $("#totl_po_amnt"+poid).val('');
					    $("#ttleamnt"+poid).val('');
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

	<table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
		<thead>
			<tr>
				<th>Project</th>
				<th>PO No.</th>
				<th>Amount</th>
				<th>Actions</th>
			</tr>
		</thead>
		<tbody class="input_fields_wrap">
			<?php 	
			if(isset($_GET['suplr_pty'])){?>
			<tr>
				<td>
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
		        <td>
		      	    <select class="form-control po" name="po[]" id="po" required>
		      	    	<option value="" selected>--Select PO--</option>
		      	    </select>
		        </td>
		        <td>
		        	<input type="text" class="form-control calalamnt totl_po_amnt" name="totl_po_amnt[]" id="totl_po_amnt" readonly required>
		        </td>
				<td align="center">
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
						</script>
						
		                <td>
					    	<select class="form-control po" name="po[]" id='<?php echo "po$t"; ?>' required>
					    		<?php echo "<option value='" .$data->pono."'>" .$data->pono."</option>"; ?>
					    	</select>
					    </td>
					    <td>
				        	<input type="text" class="form-control calalamnt totl_po_amnt" name="totl_po_amnt[]" id="totl_po_amnt<?php echo $t; ?>" value="<?php echo $data->totl_po_amnt; $snglamnt=$data->totl_po_amnt; $totlsngleamnt=$totlsngleamnt+$snglamnt;?>" readonly required>
				        </td>
						<td align="center">
							<?php if($z==1){ ?>
							<button class="btn btn-primary btn-xs add_field_button">+</button>
							<?php }else{ ?>
							<button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X </button>
							<?php } ?>
						</td>
			        </tr>
					<?php  
					$t++;
					$z++; 
				} 
			} 
			?>		
		</tbody>
		<tfoot>
			<tr>
				<td colspan="4">
					<div style="float: right;"><p>Total</p><input type="text" name="ttleamnt" id="ttleamnt" readonly value="<?php if(isset($_GET['edit_id'])){ echo $totlsngleamnt;} ?>"></div>
				</td>
			</tr>
		</tfoot>
	</table>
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
		    if( prjnm != '' && pty != ''){
			    $.ajax(
			    {
			        url:"get_po.php",
			        data:{prjj:prjnm,supl:pty,org:org},
			        type:'POST',
			        success:function(response){
			            var resp = $.trim(response);
			            $("#po").html(resp);
			        }
			    });
		    }
		});
	</script>
	<script>
		/// calculate  Amount  starts here
		$("#po").change(function(){
			var  prjnm= $("#prjnm").val();
			var po_nm = $(this).val();
			//alert(" prjnm = "+prjnm+" po = "+po_nm);
		    if( prjnm != '' && po_nm != ''){
			    $.ajax(
			    {
			        url:"get_po_amtdtls.php",
			        data:{po_nm:po_nm },
			        type:'POST',
			        success:function(response){
			            var resp = $.trim(response);
			            $("#totl_po_amnt").val(resp);
			            ttlamnt();
			        }
			    });
		    }
		    else{
		        $("#totl_po_amnt").val('');
		        $("#ttleamnt").val('');
		    }
		});
	</script>
	