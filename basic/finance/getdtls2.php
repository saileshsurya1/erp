<?php 
require_once('../auth.php');
require_once('../config.php'); 
	
	
	$igt = '';
	$csgt = '';
    $igtrcm = '';
	
	
if(!isset($_GET['transporter']))
{
	$trans = "";
}
else
{
	    $trans = $_GET['transporter'];
		$matts = "SELECT * FROM `prj_transport` WHERE `id`= '$trans'";
		$ftchmatts = mysqli_query($con,$matts); 
		while ($rowmts = mysqli_fetch_object($ftchmatts)) {
		$gstin=$rowmts->gstin;
		}
		$tt = substr($gstin, 0, 2);
		
}	
if(!isset($_GET['bst']))
{
	$bst = "";
}
else
{
	    $bst = $_GET['bst'];
		$ma = "SELECT * FROM `pur_address` WHERE `sid`= '$bst'";
		$ft = mysqli_query($con,$ma); 
		while ($ro = mysqli_fetch_object($ft)) {
		$gst_no=$ro->gst_no;
		}
		$tte = substr($gst_no, 0, 2);
	


	if($tt == $tte)
	{
		
        $csgt = 'disabled="disabled";';
	}
	else
	{
		$igt = 'disabled="disabled";';
	}
}

if(!isset($_GET['is_rcm_applicable'])){
	$is_rcm_applicable = "";
}else{
	$is_rcm_applicable = $_GET['is_rcm_applicable'];
	if($is_rcm_applicable == '0'){
		$igtrcm = '';
	}else{
		$igtrcm = 'disabled="disabled";';
	}
} ?>
<script>
	$(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $("#aptbl"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   	var jobordr = $("#jobordr").val();
	
	var vendnm = $("#vendnm").val();
	var pr_id = $("#pr_id").val();
    var x = 1; //initlal text box count
    var y = 10;
    $(add_button).click(function(e){ //on add input button click
	//$('#loadsub').load('get_subproj.php?vendnm='+vndr+'&jrqid='+vvvs+'&prid='+pr_id).fadeIn('fast');
        e.preventDefault();
		var jobordr = $("#jobordr").val();
		
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
      
		$(wrapper).append('<tr><td><select name="transportig_charg[]" class="tcharge form-control" required><option value="">---Select---</option> <?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'"); while ($fthbms = mysqli_fetch_object($getbmsqr)) { ?> <option value="<?php echo $fthbms->id; ?>"><?php echo $fthbms->subtypenm; ?></option> <?php } ?> </select></td><td><input type="text" name="hsn[]" class="hsn form-control" autocomplete="off"></td><td> <input type="text" name="qty[]" class="qty form-control" autocomplete="off" onkeyup="getValues(),getgValues()" onKeyPress="return isNumberKey(event)"></td><td> <input type="text" name="rt[]" class="rt form-control" autocomplete="off" onkeyup="getValues(),getgValues()" onKeyPress="return isNumberKey(event)"></td><td> <input type="text" readonly name="amnt[]" id="amnt" class="form-control" style="text-align: right;"></td><td><select name="igst[]" class="igst form-control" <?php echo $csgt; ?> <?php echo $igtrcm; ?> onchange="getgValues()"><option value="">Select</option><?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)){ $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; $intstrate = (int)($intstrate); ?> <option value="<?php echo $intstrate; ?>"><?php echo strtolower($gstslab); ?></option><?php } ?> </select></td><input type="hidden" name="igstamnt[]" id="igstamnt" <?php echo $csgt; ?> <?php echo $igtrcm; ?> class="form-control"><td><select name="cgst[]" class="cgst form-control" <?php echo $igt; ?> <?php echo $igtrcm; ?> onchange="getgValues(this)"><option value="">Select</option> <?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)){ $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; ?> <option value="<?php echo $intstrate; ?>"><?php echo strtolower($gstslab); ?></option> <?php } ?></select></td><input type="hidden" name="cgstamnt[]" id="cgstamnt" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="form-control"><td><select name="sgst[]" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="sgst form-control" style="pointer-events:none;" readonly> <option value="">Select</option><?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)){ $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; ?><option value="<?php echo $intstrate; ?>"><?php echo strtolower($gstslab); ?></option><?php } ?> </select></td><input type="hidden" name="sgstamnt[]" id="sgstamnt" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="form-control"><td><input type="text" name="gstamnt[]" id="gstamnt" class="form-control" style="text-align: right;" readonly></td><td><input type="text" name="totalamnt[]" id="totalamnt" class="form-control" style="text-align: right;" readonly></td><td ><button class="btn btn-xs btn-danger remove_field" style="margin-top: 5px;">X</button></td></tr>');
		//getSubProj(jobordr,x);
		  
		}
else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
		 
		
	  $(wrapper).on("click",".remove_field", function(e){ 
	        e.preventDefault(); 
			$(this).closest("tr").remove(); 
			x--;
			getgValues();
      });
	  
	  
		

		$('#matid'+y).selectize({
		    sortField: 'text'
		});

		y++;
    });
   

});
	
</script>
<div class="col-lg-12">
	<div class="table-responsive">
		<table id="aptbl" width="100%" class="table table-bordered" border="1">
			<thead>
				<tr>
					<th width="18%">T.charges</th>
					<th width="8%">HSN</th>
					<th width="8%">Qty</th>
					<th width="8%">Rate</th>
					<th width="8%">Amount</th>
					<th width="8%">IGST</th>				
					<th width="8%">CGST</th>				
					<th width="8%">SGST</th>
					<th width="8%">GST Tot.</th>
					<th width="8%">Total</th>
					<th width="3%">Action</th>
				</tr>
			</thead>
			<tbody>				
				<tr>


					<?php /*	`id`, `uniqids`, `transportig_charg`, `hsn`, `qty`, `rate`, `ammnt`, `igst`, `igstamnt`, `cgst`, `cgstamnt`, `sgst`, `sgstamnt`, `totalamnt`, `descp_fin`, `descp_fin_dt`, `descp_fin_emp`, `descp_commr`, `descp_commr_dt`, `descp_commr_emp`, `edt`, `udt`, `eby`, `status` */ ?>				







					<td>
					<select name="transportig_charg[]" class="tcharge form-control" required ><option value="">---Select---</option> <?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'"); while ($fthbms = mysqli_fetch_object($getbmsqr)) { ?> <option value="<?php echo $fthbms->id; ?>"><?php echo $fthbms->subtypenm; ?></option> <?php } ?> </select>
					</td>
					<td><input type="text" name="hsn[]" class="hsn form-control" autocomplete="off" required></td>
					<td> <input type="text" name="qty[]" class="qty form-control" autocomplete="off" onkeyup="getValues(),getgValues()" onKeyPress="return isNumberKey(event)" required></td>
					<td> <input type="text" name="rt[]" class="rt form-control" autocomplete="off" onkeyup="getValues(),getgValues()" onKeyPress="return isNumberKey(event)" required></td>
					<td> <input type="text" readonly name="amnt[]" id="amnt" class="form-control" style="text-align: right;" required></td>
					<td>
					<select name="igst[]" class="igst form-control" <?php echo $csgt; ?> <?php echo $igtrcm; ?> onchange="getgValues()" >
					<option value="">Select</option>
					<?php 
					$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con));
					while($rsm = mysqli_fetch_array($sqs))
					{
					$intstrate = $rsm['intstrate'];

					$gstslab = $rsm['gstslab'];
					$intstrate = (int)($intstrate);
					?>
					<option value="<?php echo $intstrate; ?>"><?php echo strtolower($gstslab); ?></option>
					<?php
					}
					?>
					</select>
					</td>
					<input type="hidden" name="igstamnt[]" id="igstamnt" <?php echo $csgt; ?> <?php echo $igtrcm; ?> class="form-control">
					<td>
					<select name="cgst[]" class="cgst form-control" <?php echo $igt; ?> <?php echo $igtrcm; ?> onchange="getgValues(this)">
					<option value="">Select</option>
					<?php 
					$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con));
					while($rsm = mysqli_fetch_array($sqs))
					{
					$intstrate = $rsm['intstrate'];
					$gstslab = $rsm['gstslab'];
					?>
					<option value="<?php echo $intstrate; ?>"><?php echo strtolower($gstslab); ?></option>
					<?php
					}
					?>
					</select>
					</td>
					<input type="hidden" name="cgstamnt[]" id="cgstamnt" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="form-control">
					<td>
					<select name="sgst[]" class="sgst form-control" <?php echo $igt; ?> <?php echo $igtrcm; ?>  style="pointer-events:none;" readonly>
					<option value="">Select</option>
					<?php 
					$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con));
					while($rsm = mysqli_fetch_array($sqs))
					{
					$intstrate = $rsm['intstrate'];
					$gstslab = $rsm['gstslab'];
					?>
					<option value="<?php echo $intstrate; ?>"><?php echo strtolower($gstslab); ?></option>
					<?php
					}
					?>
					</select>
					</td>
					<input type="hidden" name="sgstamnt[]" id="sgstamnt" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="form-control">
					<td><input type="text" name="gstamnt[]" id="gstamnt" class="form-control" style="text-align: right;" readonly required></td>
					<td><input type="text" name="totalamnt[]" id="totalamnt" class="form-control" style="text-align: right;" readonly required></td>
					<td><button id="addrem" class="btn btn-xs btn-primary addv">+</button></td>

				</tr>
			</tbody>
			<tfoot>
				<tr>
					<td colspan="4" style="text-align:right;padding-top:10px;"><strong>Total Amount</strong></td>
					<td><input type="text" readonly style="text-align: right;" class="form-control" name="amt" id="amt"></td>
					<td colspan="4" style="text-align:right;padding-top:10px;"><strong>Grand Total</strong></td>
					<td><input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam"></td>
				</tr>
			</tfoot>
		</table>
							
								</div>
						</div>
						
						
			<script type="text/javascript">
			$(function() {    
			//$("#transportig_charg").chosen();
			});
			</script>
      <script>
      	function isNumberKey(evt){
      	    var charCode = (evt.which) ? evt.which : event.keyCode;
      	    //if (charCode > 31 && (charCode < 48 || charCode > 57))//for disallowing Decimal
      	    if (charCode > 31 && (charCode != 46 &&(charCode < 48 || charCode > 57)))//for allowing decimal
      	    return false;
      	    return true;
      	}
        
          function getValues() {
            var qty = 0;
            var rate = 0;
			
          
            
            var obj = document.getElementsByTagName("input");
            
            for(var i=0; i<obj.length; i++) {
              if(obj[i].name == "qty[]"){ 
                var qty = obj[i].value;
              }

              if(obj[i].name == "rt[]"){
                var rate = obj[i].value;
              }  

              if(obj[i].name == "amnt[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = (qty*rate).toFixed(2);
				 
                }
                else{
                  obj[i].value = 0;
                }
              }
			  
			  
		
          }
		  }
		  
		  
		  
		  function getgValues(elmt){
			  		
			  	var cgstval=$(elmt).val();
			  	$(elmt).closest("tr").find(".sgst").val(cgstval);
			  
            var igsts = 0;
            var cgsts = 0;
            var sgsts = 0;
            var amnts = 0;
            var totalamnt = 0;
            var igstamnts = 0;
            var cgstamnts = 0;
            var sgstamnts = 0;
            var valls = 0;
            var vallsq = 0;
            var totamt = 0;
            var totamts = 0;
			
            var obj = document.getElementsByTagName("*");
			
            
            for(var i=0; i<obj.length; i++){
				
       		  if(obj[i].name == "amnt[]"){ 
                var amnts = obj[i].value;
				totamts  = (parseFloat(totamts) + parseFloat(amnts)).toFixed(2);   
              }
			  
			  if(obj[i].name == "igst[]"){ 
                var igsts = obj[i].value;  
              }
			  
			  if(obj[i].name == "cgst[]"){ 
              var cgsts = obj[i].value;  
              }
			  
			  if(obj[i].name == "sgst[]"){ 
              var sgsts = obj[i].value;  
              }
			  
		

			  if(obj[i].name == "igstamnt[]") {
				  
                if(igsts > 0 && amnts > 0){
					
					
                   var vall = (amnts * igsts)/100;
				  
                   obj[i].value = vall.toFixed(2);
				   //var igstamnts = obj[i].value;
				    
                }
                else{
                  obj[i].value = 0;
                }
              }
			  
			  if(obj[i].name == "cgstamnt[]") {
				  
                if(cgsts > 0 && amnts > 0){
					
					
                   var vall = (amnts * cgsts)/100;
				  
                   obj[i].value = vall.toFixed(2);
				   //var cgstamnts = obj[i].value;
				    
                }
                else{
                  obj[i].value = 0;
                }
              }
			  
			  if(obj[i].name == "sgstamnt[]") {
				  
                if(sgsts > 0 && amnts > 0){
					
					
                   var vall = (amnts * sgsts)/100;
				  
                   obj[i].value = vall.toFixed(2);
				   //var sgstamnts = obj[i].value;
				   
                }
                else{
                  obj[i].value = 0;
                }
              }
			  
			  
		
			  
			  if(obj[i].name == "igstamnt[]"){ 
                var igstamnts = obj[i].value;  
              }
			  
			  if(obj[i].name == "cgstamnt[]"){ 
              var cgstamnts = obj[i].value;  
              }
			  
			  if(obj[i].name == "sgstamnt[]"){ 
              var sgstamnts = obj[i].value;  
              } 
			  
			  
				if(obj[i].name == "gstamnt[]") {

				  obj[i].value = 0;

				  var vallsq = (parseFloat(igstamnts) + parseFloat(cgstamnts) + parseFloat(sgstamnts)).toFixed(2);
				  //var vallsq = Number(igstamnts + cgstamnts + sgstamnts);

				   obj[i].value = vallsq;

				}			
	
               	  
				if(obj[i].name == "totalamnt[]") {
					obj[i].value = 0;
					//var valls = (parseInt(amnts) + parseInt(igstamnts) + parseInt(cgstamnts) + parseInt(sgstamnts)).toFixed(2);
					var valls = (parseFloat(amnts) + parseFloat(igstamnts) + parseFloat(cgstamnts) + parseFloat(sgstamnts)).toFixed(2);
					if(isNaN(valls)){
						obj[i].value = 0; 
					}else{
						obj[i].value = valls; 
					}
					totamt  = (parseFloat(totamt) + parseFloat(valls)).toFixed(2);

					// console.log("amnts="+amnts);
					// console.log("igstamnts="+igstamnts);
					// console.log("cgstamnts="+cgstamnts);
					// console.log("sgstamnts="+sgstamnts);
					// console.log("totgst="+vallsq);
					// console.log("gtot="+valls);
					// console.log("gtot="+valls);
				}
      
            }
			
			 	 if(isNaN(totamts))
				 {
					 document.getElementById('amt').value  = 0;
				 }
				 else
				 {
					document.getElementById('amt').value  = totamts;
				 }
				 
				 
				 
				 if(isNaN(totamt))
				 {
					 document.getElementById('tam').value  = 0; //tam
				 }
				 else
				 {
					document.getElementById('tam').value  = totamt; //tam
				 }
				 
				 
			      

			
          }

        </script>