<?php 
	require_once('../../../auth.php'); 
	require_once('../../../config.php');
	/*error_reporting(E_ALL);
    ini_set('display_errors', 1);*/
?>
  
    <script>
		$(function(){    
		    $('#prjctnm,#subprjId1,#po1').select2();
		});
    </script>
    <?php
    if(isset($_GET['suplr_pty'])){
		$suplr_pty=$_GET['suplr_pty'];  //orgnsn
		$orgnsn=$_GET['orgnsn'];
       
    } 

	if(isset($_GET['edit_suplr_pty'])  &&  isset($_GET['edit_id'])  ){   //edit_suplr_pty   edit_ordrno
		$edit_suplr_pty=$_GET['edit_suplr_pty'];
		$orgnsn=$_GET['orgnsn'];
		
	} ?>

	
	<!--------OLD FOR APPEND START----------->
	<!-- <script>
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
			            url:"get_po.php",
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
				        url:"get_po_amtdtls.php",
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
	</script> -->
    <!--------OLD FOR APPEND END----------->
	<input type="hidden" name="ordernumber" id="ordernumber" value="<?php if(isset($_GET['suplr_pty'])){ echo $suplr_pty; } ?>"  >

	<input type="hidden" class="form-control" name="odrno" id="odrno"  value="<?php  echo $odrno;?>">
	<input type="hidden" class="form-control" name="ordernoid" id="ordernoid"  value="<?php  if(isset($_GET['suplr_pty']))	{  echo $orderid; } if(isset($_GET['edit_suplr_pty']) && isset($_GET['edit_id']) ) { $odrno=$_GET['ordrno']; echo $odrno; }  ?>">
	<input type="hidden" class="form-control" name="coltn" id="coltn"  value="<?php  echo $coltn;   ?>">
	
	<!---- Only For Project Credit limit Start ---->
	<input type="hidden" class="form-control" name="splrnm" id="splrnm"  value="<?php  if(isset($_GET['suplr_pty'])){  echo $suplr_pty; } if(isset($_GET['edit_suplr_pty']) && isset($_GET['edit_id']) ) { echo $edit_suplr_pty; }  ?>">
	<?php
	if(isset($_GET['edit_suplr_pty'])  &&  isset($_GET['edit_id'])  ){
	    ?>
	    <input type="hidden" name="allreq_suplr_id" id="allreq_suplr_id" value="<?php echo $_GET['edit_id']; ?>" class="form-control">
	    <?php
	}
	?>
	<!---- Only For Project Credit limit End ---->
	
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
			<thead>
				<tr>
					<th width="25%">Project</th>
					<th width="25%">Sub Project</th>
					<th width="25%">PO No.</th>
					<th width="25%">PO Amount</th>
					<!-- <th width="5%">Actions</th> -->
				</tr>
			</thead>
			<tbody class="input_fields_wrap">
				<?php 	
				if(isset($_GET['suplr_pty'])){
				    
				    //---Add time Project Credit limit  come from supplier Payment Assign
				    //require_once('payment_ajax.php');
				    require_once('../../payment/supplierPayment/payment_ajax.php');
				    
    				?>
    				<tr>
    					<td width="25%">
    						<!--<select class="form-control prjnm" name="prjnm[]" id="prjnm1" required onchange="get_subProject(1);">-->
    						<select class="form-control prjnm" name="prjnm[]" id="prjctnm" required onchange="get_subProject(1);">
    						   <?php		
    						    $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_po_order` x,`prj_project` y WHERE x.`status`='1' AND x.`prj_id`=y.`id` AND x.`supl_name`='$suplr_pty' GROUP BY y.`id`"); 
    							if(mysqli_num_rows($sql_fetchs) > 0) {
    								echo "<option value=''>--- Pick A Project ---</option>";
    								while ($row = mysqli_fetch_object($sql_fetchs)) { 
    									echo "<option value='" .$row->prj_id."'>" .$row->pname."</option>";
    								}
    							}else{	
    							   echo'<option value="">--No Project--</option>';
    						        
    						    } 
    							?>
    						</select>
    		            </td>
    					<td width="25%">
    						<select class="form-control subprjId" name="subprjId[]" id="subprjId1" required onchange="get_PoDtls(1);">
    						   <option value="">--Select Sub Project--</option>
    						</select>
    		            </td>
    			        <td width="25%">
    			      	    <select class="form-control po" name="po[]" id="po1" required onchange="get_PoAmount_Dtls(1);">
    			      	    	<option value="">--Select PO--</option>
    			      	    </select>
    			      	    <input type="hidden" name="prj_po_order_pounid[]" id="prj_po_order_pounid1">
    			        </td>
    			        <td width="25%">
    			        	<input type="text" class="form-control calalamnt totl_po_amnt" name="totl_po_amnt[]" id="totl_po_amnt1" readonly required>
    			        </td>
    					<!-- <td align="center" style="display: none;" width="5%">
    						<button class="btn btn-primary btn-xs add_field_button">+</button>
    		            </td> -->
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
					while($data=mysqli_fetch_object($sqlquery)){
						$prj_id   = $data->project;
						$subprjId = $data->subprjId;
				        ?>
						<tr id="append">
							<td>
								<!--<select class="form-control prjnm" name="prjnm[]" id='<?php echo "prjnm$t"; ?>' required onchange="get_subProject(<?php //echo $t; ?>);">-->
								<select class="form-control prjnm" name="prjnm[]" id='prjctnm' required onchange="get_subProject(<?php echo $t; ?>);">
									<?php
									$sqlqwerty=mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_po_order` x,`prj_project` y WHERE x.`status`='1' AND x.`prj_id`=y.`id` AND x.`supl_name`='$edit_suplr_pty' GROUP BY y.`id` ");
									if(mysqli_num_rows($sqlqwerty) > 0){
										echo "<option value=''>--- Pick A Project ---</option>";
										while ($row = mysqli_fetch_object($sqlqwerty)) { 
											$selected = ($row->prj_id == $prj_id) ? 'selected' : '';
											echo "<option value='".$row->prj_id."' $selected>" .$row->pname."</option>";
										}
									}else{ 
										echo '<option value="">--No Project--</option>';
                                    } 
                                    ?>
					            </select>
					        </td>
							<td>
								<select class="form-control subprjId" name="subprjId[]" id="subprjId<?php echo $t;?>" required onchange="get_PoDtls(<?php echo $t;?>);">
								    <?php 
									$getsprj = mysqli_query($con, "SELECT x.prj_id,x.sp_id,y.id,y.`spname` FROM `prj_po_order` x,`prj_subproject` y WHERE x.`sp_id`=y.`id` AND x.`status`='1' AND x.`prj_id`='$prj_id' AND x.`supl_name`='$edit_suplr_pty' AND x.sp_id>0 GROUP BY x.sp_id ");
                                    echo "<option value=''>---Select Sub Project---</option>";
									if (mysqli_num_rows($getsprj) > 0) {
										while ($row = mysqli_fetch_object($getsprj)) {
											$selected = ($row->sp_id == $subprjId) ? 'selected' : '';
										   echo "<option value='" . htmlspecialchars($row->id, ENT_QUOTES, 'UTF-8') . "' $selected>" . htmlspecialchars($row->spname, ENT_QUOTES, 'UTF-8') . "</option>";
										}
									} else {
										echo "<option value=''>No Record Found</option>";
									}
									?>
								</select>
							</td>
							<td>

						    	<select class="form-control po" name="po[]" id='<?php echo "po$t"; ?>' required onchange="get_PoAmount_Dtls(<?php echo $t;?>);">
						    		<?php 
						    		
	                                /*$sql = mysqli_query($con,"SELECT prj_pord.unique_id,prj_pord.po_no, pur_poturm.chque_amnt FROM `prj_po_order` prj_pord 
							            LEFT JOIN `pur_po_terms` pur_poturm ON prj_pord.unique_id=pur_poturm.unique_id
							            WHERE pur_poturm.chque_amnt!='0' AND prj_pord.po_acceptance_status = '1' AND prj_pord.prj_id='$data->project' AND prj_pord.supl_name='$edit_suplr_pty' AND prj_pord.po_no NOT IN (SELECT chqreqapnd.pono FROM `chq_rqentry` chqentry RIGHT JOIN `chq_rqentry_apnd` chqreqapnd ON chqentry.id=chqreqapnd.chq_rqentryid WHERE chqentry.aprvl_status!='4' AND chqreqapnd.pono!='$data->pono')");*/
							        //$sql = mysqli_query($con,"SELECT unique_id,po_no FROM `prj_po_order` WHERE `status`='1' AND `prj_id`='$prjid' AND `supl_name`='$splrid'");

								    $sql = mysqli_query($con,"SELECT prj_pord.unique_id,prj_pord.po_no, pur_poturm.chque_amnt FROM `prj_po_order` prj_pord 
								            LEFT JOIN `pur_po_terms` pur_poturm ON prj_pord.unique_id=pur_poturm.unique_id
								            WHERE pur_poturm.chque_amnt!='0' AND prj_pord.po_acceptance_status = '1' AND prj_pord.prj_id='$prj_id' AND prj_pord.sp_id='$subprjId' AND prj_pord.supl_name='$edit_suplr_pty' AND prj_pord.org_id='$orgnsn'");

	                                echo "<option value=''>--- Select PO ---</option>";
								    while($row = mysqli_fetch_object($sql)) {
								    	if($row->po_no == $data->pono)$selected ='selected';
								    	else $selected ='';
								        echo "<option value='".$data->pono."' ".$selected.">".$row->po_no."</option>";
								    }

						    		?>

						    	</select>
						    	<input type="hidden" name="prj_po_order_pounid[]" id="prj_po_order_pounid<?php echo "$t"; ?>" value="<?=$data->prj_po_order_pounid?>">
						    </td>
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
						<script>
							$(function(){    
								//$('#prjnm<?php echo $t; ?>,#subprjId<?php echo $t; ?>,#po<?php echo $t; ?>').select2();
								$('#prjctnm,#subprjId<?php echo $t; ?>,#po<?php echo $t; ?>').select2();
							});
						</script>
						<?php  
						$totl_chqe_amnt = $data->totl_po_amnt;

						//- get used ammount of chequest request

						
				        $get_chq_usdamt = mysqli_query($con, "SELECT SUM(x.`amount`) AS allamount,x.`prtynm`,y.pono FROM `chq_rqentry` x LEFT JOIN `chq_rqentry_apnd` y ON x.id=y.chq_rqentryid WHERE x.`aprvl_status`!='6' AND x.`prpsnm`='1' AND y.project='$prj_id' AND y.subprjId='$subprjId' AND y.prj_po_order_pounid='$data->prj_po_order_pounid' AND x.id!='$edit_id' ");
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
					
					//---Edit time Project Credit limit
				    //require_once('project_crdit_Limt/payment_ajax_edit.php');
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
	<!--- Its come from supplier Payment Assign for Project Credit Limit Start----->
	<div class="row">
    	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    	    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="totvendorpaid">Project Value </label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control" name="subprj_value" id="subprj_value" placeholder="0.00" readonly>
                    </div>
                    <div class="col-md-12" id="errorsubprjVal" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="subprjValmmsg"></strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <label for="prjnm">Project Credit Limit <span class="field_mandatory">*</span></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="SprjCrL" id="SprjCrL" onclick="extractDetails('creditLimitview', 'SubPrjCrlView')" data-toggle="modal" data-target="#myModal2" readonly>
                    <input type="hidden" class="form-control" name="SprjCrLId" id="SprjCrLId" readonly>
                    <div class="col-md-12" id="errorprjcrl" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="prjcrlmsg"></strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="totvendorpaid">Project Debit/Credit Balance </label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control pointer-cursor" name="sprjDRCRbalance_sw" id="sprjDRCRbalance_sw" onclick="extractDetails('', 'sprjDRCRDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                        <input type="hidden" class="form-control" name="sprjDRCRbalance" id="sprjDRCRbalance" readonly> <!----Subproject wise total Collection Amount--->
                        <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly> <!----Subproject wise total Collection Amount--->
                        <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly> <!---- Subproject Wise total paid Amount ='2' --->
                    </div>
                    <div class="col-md-12" id="errorsubprjValInc" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="subprjIncValmmsg"></strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <label for="prjnm">Project Inprocess Amount<span class="field_mandatory">*</span></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="totInprcesAmntSubprjwise" id="totInprcesAmntSubprjwise" onclick="extractDetails('', 'sprjDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                    <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly> <!----Payment Request Pending Sub-project Wise--->
                    <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                    <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                    <div class="col-md-12" id="errorprjInpAmnt" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="prjInpAmntmsg"></strong>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <label for="sprjnmb">Project Balance <span class="field_mandatory">*</span></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="hidden" class="form-control" name="subprj_Incvalue" id="subprj_Incvalue" placeholder="0.00" readonly>
                    <input type="text" class="form-control" name="subprj_Incvalue_SW" id="subprj_Incvalue_SW" placeholder="0.00" readonly>
                    <div class="col-md-12" id="errorsprjBamount" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="sprjBamountmsg"></strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-top: 27px;">
                <label for="note" style="color:red"> ** Note :</label>
                <label for=""> Project Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Project_Credit_Limit <label style="color:red"> + </label> Project Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Project_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
            </div>
        </div>
    </div>
    <?php 
    include("../../payment/supplierPayment/modelsForDetailsViewPage.php"); 
    //require_once("project_crdit_Limt/modelsForDetailsViewPage.php"); 
    ?>
    <!--- Its come from supplier Payment Assign for Project Credit Limit End----->
    
    <script>
    	function ttlamnt(){
		    var getdata= 0;
		    $(".calalamnt").each(function()
		    {
		      getdata += +$(this).val();
		    });
		    var getdata = getdata.toFixed(2);
		    $("#ttleamnt").val(getdata);
		}
	</script>
	<script>
		//--Get sub Project
        function get_subProject(str) {
			//var prjnm = $('#prjnm' + str).val();
			var prjnm = $('#prjctnm').val();
			var suplr_pty = "";
			var org = "";

			<?php  
			if (isset($_GET['suplr_pty'])) {
				echo "suplr_pty = '" . $_GET['suplr_pty'] . "';";
				echo "org = '" . ($orgnsn ?? '') . "';";
			} elseif (isset($_GET['edit_suplr_pty']) && isset($_GET['edit_id'])) {
				echo "suplr_pty = '" . $_GET['edit_suplr_pty'] . "';";
				echo "org = '" . ($orgnsn ?? '') . "';";
			}
			?>

			if (prjnm !== '' && suplr_pty !== '') {
				$.ajax({
					url: "Get_subProject_without_Other.php",
					type: 'POST',
					data: { prjj: prjnm, supl: suplr_pty, org: org },
					success: function(response) {
						$('#subprjId' + str).html(response);
						resetRelatedFields(str);  // Call function to reset other fields
					},
					error: function(xhr, status, error) {
						console.error("AJAX Error:", error);
						console.log("XHR Response:", xhr.responseText);
					}
				});
			} else {
				resetAllFields(str); // Call function to reset everything when no project is selected
			}
		}

        //--Get PO Details
        function get_PoDtls(str){
			//var prjnm     = $('#prjnm'+str).val();
			var prjnm     = $('#prjctnm').val();
			var subprjId  = $('#subprjId'+str).val();
			var suplr_pty = "";
            var org       = "";
			<?php  
			if (isset($_GET['suplr_pty'])) {
				echo "suplr_pty = '" . $_GET['suplr_pty'] . "';";
				echo "org = '" . ($orgnsn ?? '') . "';";
			} elseif (isset($_GET['edit_suplr_pty']) && isset($_GET['edit_id'])) {
				echo "suplr_pty = '" . $_GET['edit_suplr_pty'] . "';";
				echo "org = '" . ($orgnsn ?? '') . "';";
			}
			?>
			//if( prjnm != '' && suplr_pty != '' && subprjId!=''){
			if(subprjId!=''){
				$.ajax({
					url:"get_po.php",
					data:{prjj:prjnm,subprjId:subprjId,supl:suplr_pty,org:org},
					type:'POST',
					success: function (response) {
						var resp = $.trim(response);
						$('#po' + str).html(resp);
					},
					error: function (xhr, status, error) {
						console.error("AJAX Error:", error);
						console.log("XHR Response:", xhr.responseText);
					}
				})
			}else{
				resetRelatedFields(str);  // Call function to reset other fields
				//$('#ttleamnt").val('');
			}
		}

		//--Get PO Amount Details
        function get_PoAmount_Dtls(str){
			//var prjnm     = $('#prjnm'+str).val();
			var prjnm     = $('#prjctnm').val();
			var subprjId  = $('#subprjId'+str).val();
			var po_num    = $('#po'+str).val();
			var suplr_pty = "";
            var org       = "";
			var edit_id   = "";
			<?php  
			if (isset($_GET['suplr_pty']) && !empty($_GET['suplr_pty'])) {
				echo "suplr_pty = '" . $_GET['suplr_pty'] . "';";
				echo "org = '" . ($orgnsn ?? '') . "';";
			} elseif (isset($_GET['edit_suplr_pty']) && (isset($_GET['edit_id']) && !empty($_GET['edit_id']))) {
				echo "suplr_pty = '" . $_GET['edit_suplr_pty'] . "';";
				echo "org = '" . ($orgnsn ?? '') . "';";
				echo "edit_id = '" . $_GET['edit_id'] . "';";
			}
			?>
			if( prjnm != '' && subprjId != '' && po_num != ''){;
			//if(po_num != ''){
			    var requestData = {
					action: "get_po_usedamnt",
					po_num: po_num,
					prj_id: prjnm,
					subprjId: subprjId,
					party_nm: suplr_pty,
					org: org
				};

				if (edit_id !== "") {
					requestData.edit_id = edit_id;
				}
				$.ajax({
					url:"get_po_amtdtls.php",
					type:'POST',
					data: requestData,
					success: function(response) {
						var resp = $.trim(response);

						if (resp.includes("*")) { 
							var orderinfo = resp.split("*");
							console.log("Parsed Data:", orderinfo);

							$('#totl_po_amnt'+str).val(orderinfo[0]);
							$("#totl_chqe_amnt").val(orderinfo[0]);
							$('#prj_po_order_pounid'+str).val(orderinfo[1]);
							$('#totl_used_amt').val(orderinfo[2]);
							$('#remen_chqe_amt').val(orderinfo[0] - orderinfo[2]); 
							ttlamnt();
						} else {
							console.error("Invalid response format:", resp);
						}
					},
					error: function(xhr, status, error) {
						console.error("AJAX Error:", error);
						console.log("XHR Response:", xhr.responseText);
					}
				});
			}else{
				$('#totl_po_amnt'+str).val('');
				$('#prj_po_order_pounid'+str).val('');
				$('#totl_chqe_amnt').val('');
				$('#totl_used_amt').val('');
				$('#remen_chqe_amt').val(''); 
				//$('#ttleamnt").val('');
			}
		}
		
	</script>
	<script>
		$(document).ready(function(){
            ttlamnt();
		});

		// Function to reset all related fields when project changes
		function resetRelatedFields(str) {
			$('#po' + str).html('<option value="">--- Select PO ---</option>'); 
			$('#totl_po_amnt' + str).val('');
			$('#prj_po_order_pounid' + str).val('');
			$('#totl_chqe_amnt').val('');
			$('#totl_used_amt').val('');
			$('#remen_chqe_amt').val('');
		}

		// Function to reset everything when no project is selected
		function resetAllFields(str) {
			$('#subprjId' + str).html('<option value="">--Select Sub Project--</option>');
			resetRelatedFields(str); 
		}
	</script>
	
	