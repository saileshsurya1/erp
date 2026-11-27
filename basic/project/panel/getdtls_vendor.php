<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
	
	
	$igt = '';
	$csgt = '';
	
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
   
    $(add_button).click(function(e){ //on add input button click
	//$('#loadsub').load('get_subproj.php?vendnm='+vndr+'&jrqid='+vvvs+'&prid='+pr_id).fadeIn('fast');
        e.preventDefault();
		var jobordr = $("#jobordr").val();
		
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
      
		$(wrapper).append('<tr id="demo"><td><div id="loadsub'+x+'"><select name="subproj[]" id="subproj" class="form-control"><option value="">---Select---</option></select></div></td><td><input type="text" name="bm[]" id="bm" class="form-control"></td><td><input type="text" name="wnm[]" id="wnm" class="form-control"></td><td> <input type="text" name="qty[]" id="qty" class="form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></td><td> <input type="text" name="rt[]" id="rt" class="form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></td><td> <input type="text" name="amnt[]" id="amnt" class="form-control"></td> <td><select name="igst[]" id="igst" class="form-control" <?php echo $csgt; ?> onchange="getgValues()"> <option value="">Select</option> <?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con)); 			while($rsm = mysqli_fetch_array($sqs)) 	{ $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; $intstrate = (int)($intstrate); ?> <option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option> <?php } ?> 	</select> </td> <td> <input type="text" name="igstamnt[]" id="igstamnt" <?php echo $csgt; ?> class="form-control"></td> <td> <select name="cgst[]" id="cgst" class="form-control" <?php echo $igt; ?> onchange="getgValues()"> <option value="">Select</option> <?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)) { $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; ?> <option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option> <?php } ?> 	</select> </td> <td><input type="text" name="cgstamnt[]" id="cgstamnt" <?php echo $igt; ?> class="form-control"></td> <td> <select name="sgst[]" id="sgst" class="form-control" <?php echo $igt; ?> onchange="getgValues()"> <option value="">Select</option> <?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)) { $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; ?> <option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option> <?php } ?> </select> </td> <td><input type="text" name="sgstamnt[]" id="sgstamnt" <?php echo $igt; ?> class="form-control"></td> <td><input type="text" name="totl[]" id="totl" class="form-control"></td><td><button id="remove_field" class="btn btn-xs btn-danger" style="margin-top: 5px;">X</button></td></tr>');
		getSubProj(jobordr,x);
		  
		}
else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
		 
	   	  $(wrapper).on("click","#remove_field", function(e){ 
        e.preventDefault(); 
		$(this).closest('#demo').remove(); 
		x--;
      });
	
	  
		

    });

});
	
</script>
		<div class="col-lg-12" style="padding: 20px;margin-bottom: 15px;">
							<div class="table-responsive">
							<table id="aptbl" width="100%" class="table table-bordered" border="1">
							<tr>
							<th width="8%">Sub Proj</th>
							<th width="8%">B.M.</th>
							<th width="8%">W.Name</th>
							<th width="8%">Qty</th>
							<th width="8%">Rate</th>
							<th width="8%">Amount</th>
							<th width="11%">IGST</th>
							<th width="8%">Amount</th>
							<th width="11%">CGST</th>
							<th width="8%">Amount</th>
							<th width="11%">SGST</th>
							<th width="8%">Amount</th>
							<th width="8%">Total</th>
							<th width="3%">Action</th>
							</tr>
							
							<tr>
							
							
		<?php /*	`id`, `uniqids`, `transportig_charg`, `hsn`, `qty`, `rate`, `ammnt`, `igst`, `igstamnt`, `cgst`, `cgstamnt`, `sgst`, `sgstamnt`, `totalamnt`, `descp_fin`, `descp_fin_dt`, `descp_fin_emp`, `descp_commr`, `descp_commr_dt`, `descp_commr_emp`, `edt`, `udt`, `eby`, `status` */ ?>				
							
				
			<td>
			<div id="loadsub1">
			<select name="subproj[]" id="subproj" class="form-control">
			<option value="">---Select---</option>
			</select>
			</div>
			</td>
			<td>
			<input type="text" name="bm[]" id="bm" class="form-control">
			</td>
			<td>
			<input type="text" name="wnm[]" id="wnm" class="form-control">
			</td>
            <td> <input type="text" name="qty[]" id="qty" class="form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></td>
			<td> <input type="text" name="rt[]" id="rt" class="form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></td>
			<td> <input type="text" name="amnt[]" id="amnt" class="form-control"></td>
			<td>
			<select name="igst[]" id="igst" class="form-control" <?php echo $csgt; ?> onchange="getgValues()">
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
			<td> <input type="text" name="igstamnt[]" id="igstamnt" <?php echo $csgt; ?> class="form-control"></td>
			<td>
			<select name="cgst[]" id="cgst" class="form-control" <?php echo $igt; ?> onchange="getgValues()">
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
			<td><input type="text" name="cgstamnt[]" id="cgstamnt" <?php echo $igt; ?> class="form-control"></td>
			<td>
			<select name="sgst[]" id="sgst" class="form-control" <?php echo $igt; ?> onchange="getgValues()">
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
			<td><input type="text" name="sgstamnt[]" id="sgstamnt" <?php echo $igt; ?> class="form-control"></td>
			<td><input type="text" name="totl[]" id="totl" class="form-control"></td>
			<td><button id="addrem" class="btn btn-xs btn-primary addv">+</button></td>
			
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
            var totl = 0;
            
            var obj = document.getElementsByTagName("*");
			//var objs = document.getElementsByTagName("select");
            
            for(var i=0; i<obj.length; i++) {
				
       		  if(obj[i].name == "amnt[]"){ 
                var amnts = obj[i].value;
				   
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
				    
                }
                else{
                  obj[i].value = 0;
                }
              }
			  
			  if(obj[i].name == "cgstamnt[]") {
				  
                if(cgsts > 0 && amnts > 0){
					
					
                   var vall = (amnts * cgsts)/100;
				  
                   obj[i].value = vall.toFixed(2);
				    
                }
                else{
                  obj[i].value = 0;
                }
              }
			  
			  if(obj[i].name == "sgstamnt[]") {
				  
                if(sgsts > 0 && amnts > 0){
					
					
                   var vall = (amnts * sgsts)/100;
				  
                   obj[i].value = vall.toFixed(2);
				   
                }
                else{
                  obj[i].value = 0;
                }
              }
			  
	
               gettotal(); 

              

            }
          }
		  
			function gettotal()
			{
			
			var igstamnts = 0;
            var cgstamnts = 0;
            var sgstamnts = 0;
            var amnts = 0;
            var totl = 0;
            
            var obj = document.getElementsByTagName("*");
			//var objs = document.getElementsByTagName("select");
            
            for(var i=0; i<obj.length; i++) {
				
       		  if(obj[i].name == "amnt[]"){ 
                var amnts = obj[i].value;
				   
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
			  

			  if(obj[i].name == "totl[]") {
				  
				   
				  
				  obj[i].value = 0;

                  var vall = (parseInt(amnts) + parseInt(igstamnts) + parseInt(cgstamnts) + parseInt(sgstamnts)).toFixed(2);
				  
				 
				  
                   obj[i].value = vall;
              
			  }
                

              

              }
			}
        
        </script>