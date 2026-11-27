<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
	
	
	$igt = '';
	$csgt = '';
    $igtrcm = '';
	
if(!isset($_GET['bst']))
{
	$bst = "";
}
else
{
	$bst = $_GET['bst'];
	


	if($bst != '20')
	{
		$igt = 'disabled="disabled";';

	}
	else
	{
		$csgt = 'disabled="disabled";';
	}
}

if(!isset($_GET['is_rcm_applicable']))
{
	$is_rcm_applicable = "";
}
else
{
	$is_rcm_applicable = $_GET['is_rcm_applicable'];
	


	if($is_rcm_applicable == '1' || $is_rcm_applicable == '0')
	{
		$igtrcm = '';

	}
	else
	{
		$igtrcm = 'disabled="disabled";';
	}
}



?>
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
      
		$(wrapper).append('<tr><td><input type="text" name="transportig_charg[]" id="transportig_charg" class="form-control"></td><td><input type="text" name="hsn[]" id="hsn" class="form-control"></td><td> <input type="text" name="qty[]" id="qty" class="form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></td><td> <input type="text" name="rt[]" id="rt" class="form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></td><td> <input type="text" name="amnt[]" id="amnt" class="form-control"></td><td><select name="igst[]" id="igst" class="form-control" <?php echo $csgt; ?> <?php echo $igtrcm; ?> onchange="getgValues()"><option value="">Select</option><?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)){ $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; $intstrate = (int)($intstrate); ?> <option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option><?php } ?> </select></td><input type="hidden" name="igstamnt[]" id="igstamnt" <?php echo $csgt; ?> <?php echo $igtrcm; ?> class="form-control"><td><select name="cgst[]" id="cgst" class="form-control" <?php echo $igt; ?> <?php echo $igtrcm; ?> onchange="getgValues()"><option value="">Select</option> <?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)){ $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; ?> <option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option> <?php } ?></select></td><input type="hidden" name="cgstamnt[]" id="cgstamnt" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="form-control"><td><select name="sgst[]" id="sgst" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="form-control" onchange="getgValues()"> <option value="">Select</option><?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)){ $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; ?><option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option><?php } ?> </select></td><input type="hidden" name="sgstamnt[]" id="sgstamnt" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="form-control"><td><input type="text" name="gstamnt[]" id="gstamnt" class="form-control" readonly></td><td><input type="text" name="totalamnt[]" id="totalamnt" class="form-control" readonly></td><td class="remove_field"><button class="btn btn-xs btn-danger" style="margin-top: 5px;">X</button></td></tr>');
		//getSubProj(jobordr,x);
		  
		}
else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
		 
		
	  $(wrapper).on("click",".remove_field", function(e){ 
        e.preventDefault(); 
		$(this).parent().remove(); 
		x--;
      });
	  
	  
		

		$('#matid'+y).selectize({
		    sortField: 'text'
		});

		y++;
    });
   

});
	
</script>
		<div class="col-lg-12" style="padding: 20px;margin-bottom: 15px;">
							<div class="table-responsive">
							<table id="aptbl" width="100%" class="table table-bordered" border="1">
							<tr>
							<th width="8%">T.charges</th>
							<th width="8%">HSN</th>
							<th width="8%">Qty</th>
							<th width="8%">Rate</th>
							<th width="8%">Amount</th>
							<th width="11%">IGST</th>
							
							<th width="11%">CGST</th>
							
							<th width="11%">SGST</th>
							<th width="8%">GST Tot.</th>
							<th width="8%">Total</th>
							<th width="3%">Action</th>
							</tr>
							
							<tr>
							
							
		<?php /*	`id`, `uniqids`, `transportig_charg`, `hsn`, `qty`, `rate`, `ammnt`, `igst`, `igstamnt`, `cgst`, `cgstamnt`, `sgst`, `sgstamnt`, `totalamnt`, `descp_fin`, `descp_fin_dt`, `descp_fin_emp`, `descp_commr`, `descp_commr_dt`, `descp_commr_emp`, `edt`, `udt`, `eby`, `status` */ ?>				
							
							
			
							
							
							
							
			<td><input type="text" name="transportig_charg[]" id="transportig_charg" class="form-control"></td>
			<td><input type="text" name="hsn[]" id="hsn" class="form-control"></td>
            <td> <input type="text" name="qty[]" id="qty" class="form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></td>
			<td> <input type="text" name="rt[]" id="rt" class="form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></td>
			<td> <input type="text" name="amnt[]" id="amnt" class="form-control"></td>
			<td>
			<select name="igst[]" id="igst" class="form-control" <?php echo $csgt; ?> <?php echo $igtrcm; ?> onchange="getgValues()">
			<option value="">Select</option>
			<?php 
			$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con));
			while($rsm = mysqli_fetch_array($sqs))
			{
			$intstrate = $rsm['intstrate'];
			
			$gstslab = $rsm['gstslab'];
			$intstrate = (int)($intstrate);
			?>
			<option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option>
			<?php
			}
			?>
			</select>
			</td>
			<input type="hidden" name="igstamnt[]" id="igstamnt" <?php echo $csgt; ?> <?php echo $igtrcm; ?> class="form-control">
			<td>
			<select name="cgst[]" id="cgst" class="form-control" <?php echo $igt; ?> <?php echo $igtrcm; ?> onchange="getgValues()">
			<option value="">Select</option>
			<?php 
			$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con));
			while($rsm = mysqli_fetch_array($sqs))
			{
			$intstrate = $rsm['intstrate'];
			$gstslab = $rsm['gstslab'];
			?>
			<option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option>
			<?php
			}
			?>
			</select>
			</td>
			<input type="hidden" name="cgstamnt[]" id="cgstamnt" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="form-control">
			<td>
			<select name="sgst[]" id="sgst" class="form-control" <?php echo $igt; ?> <?php echo $igtrcm; ?> onchange="getgValues()">
			<option value="">Select</option>
			<?php 
			$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con));
			while($rsm = mysqli_fetch_array($sqs))
			{
			$intstrate = $rsm['intstrate'];
			$gstslab = $rsm['gstslab'];
			?>
			<option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option>
			<?php
			}
			?>
			</select>
			</td>
			<input type="hidden" name="sgstamnt[]" id="sgstamnt" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="form-control">
			<td><input type="text" name="gstamnt[]" id="gstamnt" class="form-control" readonly></td>
			<td><input type="text" name="totalamnt[]" id="totalamnt" class="form-control" readonly></td>
			<td><button id="addrem" class="btn btn-xs btn-primary addv">+</button></td>
			
			</tr>
							
							
				
							</table>
							<table width="100%" class="table table-bordered" border="1">
							<tr>
							<td width="30" style="text-align:right;">Total Amount :</td>
							<td width="20"><div><input type="text" readonly style="text-align: right;" class="form-control" name="amt" id="amt"></div></td>
							<td width="30" style="text-align:right;">Grand Total :</td>
							<td width="20"><div><input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam"></div></td>
							</tr>
							</table>
							
								</div>
						</div>
						        <script>
        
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
		  
		  
		  
		  function getgValues(){
			  
			  
			  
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
				totamts  = (parseInt(totamts) + parseInt(amnts)).toFixed(2)   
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

                  var vallsq = (parseInt(igstamnts) + parseInt(cgstamnts) + parseInt(sgstamnts)).toFixed(2);

                   obj[i].value = vallsq;
              
			  }
	
               	  
				  if(obj[i].name == "totalamnt[]") {

				  obj[i].value = 0;

                  var valls = (parseInt(amnts) + parseInt(igstamnts) + parseInt(cgstamnts) + parseInt(sgstamnts)).toFixed(2);
				
                   obj[i].value = valls;
				   totamt  = (parseInt(totamt) + parseInt(valls)).toFixed(2);
			     }
      
            }
			
			 	  
			      document.getElementById('amt').value  = totamts; //amt
			      document.getElementById('tam').value  = totamt; //tam

			
          }

        </script>